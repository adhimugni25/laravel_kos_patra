<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class AdminBookingController extends Controller
{
    public function index()
    {
        $data_pesanan = DB::table('pemesanan as p')
            ->leftJoin('users as u', 'p.id_user', '=', 'u.id_user')
            ->leftJoin('kamar as k', 'p.id_kamar', '=', 'k.id_kamar')
            ->select('p.id_pemesanan', 'p.created_at', 'u.nama_lengkap', 'k.kode_kamar')
            ->where('p.status_pemesanan', 'menunggu')
            ->orderByDesc('p.created_at')
            ->get();

        return view('admin.pemesanan', compact('data_pesanan'));
    }

    public function show($id)
    {
        $data = DB::table('pemesanan as p')
            ->join('users as u', 'p.id_user', '=', 'u.id_user')
            ->join('kamar as k', 'p.id_kamar', '=', 'k.id_kamar')
            ->select(
                'p.*', 'u.nama_lengkap', 'u.nik', 'u.no_hp', 'u.foto_ktp',
                'k.kode_kamar'
            )
            ->where('p.id_pemesanan', $id)
            ->first();

        if (!$data) {
            return redirect('admin/pemesanan')->with('error', 'Data tidak ditemukan!');
        }

        // Ekstrak bukti_bayar dari catatan_penyewa
        $bukti_bayar = '';
        if (preg_match('/\[Bukti:\s*(.*?)\]/', $data->catatan_penyewa, $matches)) {
            $bukti_bayar = 'storage/' . trim($matches[1]);
        }
        $data->bukti_bayar = $bukti_bayar;

        // Fix foto_ktp
        if ($data->foto_ktp && !str_starts_with($data->foto_ktp, 'storage/')) {
            $data->foto_ktp = 'storage/' . $data->foto_ktp;
        }

        return view('admin.detail_pemesanan', compact('data'));
    }

    public function accept(Request $request, $id)
    {
        $catatan_admin = $request->catatan_admin;
        $admin_login = Auth::id();

        try {
            DB::beginTransaction();

            $pemesanan = DB::table('pemesanan')->where('id_pemesanan', $id)->first();
            $pembayaran = DB::table('pembayaran')->where('id_pemesanan', $id)->first();

            DB::table('pemesanan')->where('id_pemesanan', $id)->update([
                'status_pemesanan' => 'dikonfirmasi',
                'catatan_admin' => $catatan_admin,
                'dikonfirmasi_oleh' => $admin_login
            ]);

            $tanggal_mulai = $pemesanan->tanggal_mulai;
            $lama_sewa = $pemesanan->lama_sewa;
            
            $date = new \DateTime($tanggal_mulai);
            $date->modify("+$lama_sewa month");
            $tanggal_keluar = $date->format('Y-m-d');

            $id_penghuni_baru = DB::table('penghuni')->insertGetId([
                'id_pemesanan' => $id,
                'id_user' => $pemesanan->id_user,
                'id_kamar' => $pemesanan->id_kamar,
                'tanggal_masuk' => $tanggal_mulai,
                'tanggal_keluar' => $tanggal_keluar,
                'status' => 'aktif'
            ]);

            // Buat record pembayaran baru jika belum ada
            $existingPay = DB::table('pembayaran')->where('id_pemesanan', $id)->first();
            if (!$existingPay) {
                $tambah_wifi = $pemesanan->catatan_penyewa && str_contains($pemesanan->catatan_penyewa, 'WiFi') ? 1 : 0;
                $harga_sewa  = DB::table('kamar')->where('id_kamar', $pemesanan->id_kamar)->value('harga_sewa') ?? 0;
                $harga_wifi  = 0;
                if ($tambah_wifi) {
                    $harga_wifi = DB::table('fasilitas')->where('nama_fasilitas', 'like', '%WiFi%')->value('biaya_tambahan') ?? 0;
                }
                DB::table('pembayaran')->insert([
                    'id_penghuni'   => $id_penghuni_baru,
                    'id_pemesanan'  => (int)$id,
                    'tagihan_sewa'  => $harga_sewa,
                    'tagihan_wifi'  => $harga_wifi,
                    'total_tagihan' => $harga_sewa + $harga_wifi,
                    'jumlah_bayar'  => $harga_sewa + $harga_wifi,
                    'tanggal_bayar' => now()->format('Y-m-d'),
                    'metode_bayar'  => 'transfer',
                    'status'        => 'lunas',
                    'periode_bulan' => date('n', strtotime($tanggal_mulai)),
                    'periode_tahun' => date('Y', strtotime($tanggal_mulai)),
                    'created_at'    => now(),
                ]);
            } else {
                DB::table('pembayaran')->where('id_pemesanan', $id)->update([
                    'id_penghuni'   => $id_penghuni_baru,
                    'status'        => 'lunas',
                    'tanggal_bayar' => now()->format('Y-m-d'),
                    'metode_bayar'  => 'transfer'
                ]);
            }

            // Dapatkan id_pembayaran yang terkait
            $pembayaranAkhir = DB::table('pembayaran')->where('id_pemesanan', $id)->first();
            
            // Generate record kuitansi
            $cekKuitansi = DB::table('kuitansi')->where('id_pembayaran', $pembayaranAkhir->id_pembayaran)->first();
            if (!$cekKuitansi) {
                DB::table('kuitansi')->insert([
                    'id_pembayaran' => $pembayaranAkhir->id_pembayaran,
                    'no_kuitansi' => 'KP-' . time() . '-' . $pembayaranAkhir->id_pembayaran,
                    'tanggal_terbit' => now()->format('Y-m-d'),
                    'diterbitkan_oleh' => $admin_login,
                    'qr_token' => \Illuminate\Support\Str::random(32),
                ]);
            }

            DB::table('kamar')->where('id_kamar', $pemesanan->id_kamar)->update(['status' => 'terisi']);

            DB::commit();
            return redirect('admin/pemesanan')->with('success', 'Pemesanan disetujui! Penghuni berhasil ditambahkan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect('admin/pemesanan')->with('error', 'Gagal memproses database: ' . $e->getMessage());
        }
    }

    public function reject(Request $request, $id)
    {
        $catatan_admin = $request->catatan_admin;
        $admin_login = Auth::id();

        try {
            DB::beginTransaction();

            DB::table('pemesanan')->where('id_pemesanan', $id)->update([
                'status_pemesanan' => 'dibatalkan',
                'catatan_admin'    => $catatan_admin,
                'dikonfirmasi_oleh' => $admin_login
            ]);

            // Kembalikan status kamar jadi tersedia
            $pemesanan = DB::table('pemesanan')->where('id_pemesanan', $id)->first();
            if ($pemesanan) {
                DB::table('kamar')->where('id_kamar', $pemesanan->id_kamar)->update(['status' => 'tersedia']);
            }

            DB::commit();
            return redirect('admin/pemesanan')->with('success', 'Pemesanan ditolak dan kamar dikembalikan ke status tersedia.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect('admin/pemesanan')->with('error', 'Gagal memproses database: ' . $e->getMessage());
        }
    }
}
