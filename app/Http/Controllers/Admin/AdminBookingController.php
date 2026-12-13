<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\TagihanService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class AdminBookingController extends Controller
{
    public function index(Request $request)
    {
        $q      = trim((string) $request->query('q', ''));
        $status = (string) $request->query('status', '');

        $data_pesanan = DB::table('pemesanan as p')
            ->leftJoin('users as u', 'p.id_user', '=', 'u.id_user')
            ->leftJoin('kamar as k', 'p.id_kamar', '=', 'k.id_kamar')
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($w) use ($q) {
                    $w->where('u.nama_lengkap', 'like', '%' . $q . '%')
                        ->orWhere('k.kode_kamar', 'like', '%' . $q . '%');
                });
            })
            ->when(in_array($status, ['menunggu', 'dikonfirmasi', 'aktif', 'dibatalkan'], true), function ($query) use ($status) {
                $query->where('p.status_pemesanan', $status);
            })
            ->select('p.id_pemesanan', 'p.created_at', 'p.status_pemesanan', 'u.nama_lengkap', 'k.kode_kamar')
            ->orderByDesc('p.created_at')
            ->paginate(15)
            ->withQueryString();

        return view('admin.pemesanan', compact('data_pesanan', 'q', 'status'));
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

            $pemesanan = DB::table('pemesanan')->where('id_pemesanan', $id)->where('status_pemesanan', 'menunggu')->lockForUpdate()->first();
            if (!$pemesanan) {
                DB::rollBack();
                return redirect('admin/pemesanan')->with('error', 'Pemesanan sudah diproses atau tidak ditemukan.');
            }
            $kamar = DB::table('kamar')->where('id_kamar', $pemesanan->id_kamar)->lockForUpdate()->first();
            if (!$kamar || $kamar->status !== 'dipesan') {
                DB::rollBack();
                return redirect('admin/pemesanan')->with('error', 'Kamar tidak lagi tersedia untuk pemesanan ini.');
            }

            DB::table('pemesanan')->where('id_pemesanan', $id)->update([
                'status_pemesanan'  => 'aktif',
                'catatan_admin'     => $catatan_admin,
                'dikonfirmasi_oleh' => $admin_login,
            ]);

            $tanggal_mulai = $pemesanan->tanggal_mulai;
            $lama_sewa     = (int) $pemesanan->lama_sewa;

            $date = new \DateTime($tanggal_mulai);
            $date->modify("+{$lama_sewa} month");
            $tanggal_keluar = $date->format('Y-m-d');

            // Bukti transfer yang dikirim saat memesan ikut disimpan ke tabel pembayaran.
            $bukti = null;
            if (preg_match('/\[Bukti:\s*(.*?)\]/', (string) $pemesanan->catatan_penyewa, $matches)) {
                $bukti = trim($matches[1]);
            }

            $id_penghuni_baru = DB::table('penghuni')->insertGetId([
                'id_pemesanan'   => $id,
                'id_user'        => $pemesanan->id_user,
                'id_kamar'       => $pemesanan->id_kamar,
                'tanggal_masuk'  => $tanggal_mulai,
                'tanggal_keluar' => $tanggal_keluar,
                'status'         => 'aktif',
                'pakai_wifi'     => (bool) $pemesanan->pakai_wifi,
            ]);

            $hargaSewa = (float) ($kamar->harga_sewa ?? 0);
            $hargaWifi = (bool) $pemesanan->pakai_wifi
                ? (float) (DB::table('fasilitas')->where('nama_fasilitas', 'WiFi')->value('biaya_tambahan') ?? 0)
                : 0.0;
            $total = $hargaSewa + $hargaWifi;

            $service = app(TagihanService::class);
            $penghuniJadwal = (object) [
                'id_penghuni'    => $id_penghuni_baru,
                'id_pemesanan'   => (int) $id,
                'id_kamar'       => $pemesanan->id_kamar,
                'tanggal_masuk'  => $tanggal_mulai,
                'tanggal_keluar' => $tanggal_keluar,
                'status'         => 'aktif',
                'pakai_wifi'     => $pemesanan->pakai_wifi,
            ];
            $periodeBulan = (int) date('n', strtotime($tanggal_mulai));
            $periodeTahun = (int) date('Y', strtotime($tanggal_mulai));
            $jatuhTempo   = $service->tanggalJatuhTempo($penghuniJadwal, $periodeBulan, $periodeTahun)->toDateString();

            $existingPay = DB::table('pembayaran')->where('id_pemesanan', $id)->first();

            if (!$existingPay) {
                $idPembayaran = DB::table('pembayaran')->insertGetId([
                    'id_penghuni'   => $id_penghuni_baru,
                    'id_pemesanan'  => (int) $id,
                    'tagihan_sewa'  => $hargaSewa,
                    'tagihan_wifi'  => $hargaWifi,
                    'total_tagihan' => $total,
                    'jumlah_bayar'  => $total,
                    'tanggal_bayar' => now()->format('Y-m-d'),
                    'metode_bayar'  => 'transfer',
                    'bukti_bayar'   => $bukti,
                    'status'        => 'lunas',
                    'periode_bulan' => $periodeBulan,
                    'periode_tahun' => $periodeTahun,
                    'tanggal_jatuh_tempo' => $jatuhTempo,
                    'created_at'    => now(),
                ]);
                DB::table('pembayaran')->where('id_pembayaran', $idPembayaran)->update([
                    'no_kuitansi'      => 'KP-' . now()->format('Ymd') . '-' . $idPembayaran,
                    'qr_token'         => Str::random(32),
                    'tanggal_terbit'   => now()->toDateString(),
                    'diterbitkan_oleh' => $admin_login,
                ]);
            } else {
                DB::table('pembayaran')->where('id_pemesanan', $id)->update([
                    'id_penghuni'      => $id_penghuni_baru,
                    'tagihan_sewa'     => $hargaSewa,
                    'tagihan_wifi'     => $hargaWifi,
                    'total_tagihan'    => $total,
                    'jumlah_bayar'     => $total,
                    'bukti_bayar'      => $existingPay->bukti_bayar ?: $bukti,
                    'status'           => 'lunas',
                    'tanggal_bayar'    => now()->format('Y-m-d'),
                    'metode_bayar'     => 'transfer',
                    'no_kuitansi'      => $existingPay->no_kuitansi ?: ('KP-' . now()->format('Ymd') . '-' . $existingPay->id_pembayaran),
                    'qr_token'         => $existingPay->qr_token ?: Str::random(32),
                    'tanggal_terbit'   => $existingPay->tanggal_terbit ?: now()->toDateString(),
                    'diterbitkan_oleh' => $admin_login,
                    'tanggal_jatuh_tempo' => $existingPay->tanggal_jatuh_tempo ?: $jatuhTempo,
                ]);
            }

            // Tagihan periode berikutnya hanya dibuat bila durasi sewa masih berjalan.
            $service->pastikanTagihanBerikutnya($penghuniJadwal);

            DB::table('kamar')->where('id_kamar', $pemesanan->id_kamar)->update(['status' => 'ditempati']);

            DB::commit();
            return redirect('admin/pemesanan')->with('success', 'Pemesanan disetujui! Penghuni dan tagihan pertama berhasil dibuat.');
        } catch (\Throwable $e) {
            DB::rollBack();
            report($e);
            return redirect('admin/pemesanan')->with('error', 'Gagal memproses pemesanan. Silakan coba lagi.');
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
        } catch (\Throwable $e) {
            DB::rollBack();
            report($e);
            return redirect('admin/pemesanan')->with('error', 'Gagal menolak pemesanan. Silakan coba lagi.');
        }
    }
}
