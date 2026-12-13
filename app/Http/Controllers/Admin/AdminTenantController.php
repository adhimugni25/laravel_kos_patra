<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\TagihanService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminTenantController extends Controller
{
    public function index(Request $request)
    {
        $q      = trim((string) $request->query('q', ''));
        $status = (string) $request->query('status', '');

        $data_penghuni = DB::table('penghuni as p')
            ->join('users as u', 'p.id_user', '=', 'u.id_user')
            ->join('kamar as k', 'p.id_kamar', '=', 'k.id_kamar')
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($w) use ($q) {
                    $w->where('u.nama_lengkap', 'like', '%' . $q . '%')
                        ->orWhere('u.no_hp', 'like', '%' . $q . '%')
                        ->orWhere('k.kode_kamar', 'like', '%' . $q . '%');
                });
            })
            ->when(in_array($status, ['aktif', 'keluar'], true), function ($query) use ($status) {
                $query->where('p.status', $status);
            })
            ->select(
                'p.id_penghuni', 'p.tanggal_masuk', 'p.tanggal_keluar', 'p.status',
                'u.nama_lengkap', 'u.no_hp', 'u.jenis_kelamin',
                'k.kode_kamar',
                'p.pakai_wifi'
            )
            ->orderByDesc('p.tanggal_masuk')
            ->paginate(15)
            ->withQueryString();

        return view('admin.penghuni', compact('data_penghuni', 'q', 'status'));
    }

    public function create()
    {
        $users = DB::table('users')
            ->where('role', 'penyewa')
            ->whereNotNull('nama_lengkap')
            ->whereNotIn('id_user', function ($query) {
                $query->select('id_user')->from('penghuni')->where('status', 'aktif');
            })
            ->select('id_user', 'nama_lengkap')
            ->orderBy('nama_lengkap')
            ->get();

        $kamar_tersedia = DB::table('kamar')
            ->where('status', 'tersedia')
            ->select('id_kamar', 'kode_kamar')
            ->get();

        return view('admin.tambah_penghuni', compact('users', 'kamar_tersedia'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_user' => 'required|exists:users,id_user',
            'id_kamar' => 'required|exists:kamar,id_kamar',
            'tanggal_masuk' => 'required|date',
            'tanggal_keluar' => 'required|date'
        ]);

        try {
            DB::beginTransaction();

            $room = DB::table('kamar')->where('id_kamar', $request->id_kamar)->lockForUpdate()->first();
            if (!$room || $room->status !== 'tersedia') {
                DB::rollBack();
                return back()->withInput()->with('error', 'Kamar tidak tersedia.');
            }

            $pakaiWifi = $request->boolean('wifi');
            $service   = app(TagihanService::class);

            $id_penghuni = DB::table('penghuni')->insertGetId([
                'id_user'        => $request->id_user,
                'id_kamar'       => $request->id_kamar,
                'tanggal_masuk'  => $request->tanggal_masuk,
                'tanggal_keluar' => $request->tanggal_keluar,
                'status'         => 'aktif',
                'pakai_wifi'     => $pakaiWifi,
            ]);

            DB::table('kamar')->where('id_kamar', $request->id_kamar)->update(['status' => 'ditempati']);

            // Buat tagihan pertama agar penghuni langsung memiliki kewajiban bayar.
            $hargaWifi = $pakaiWifi
                ? (DB::table('fasilitas')->where('nama_fasilitas', 'WiFi')->value('biaya_tambahan') ?? 0)
                : 0;
            $total = (float) $room->harga_sewa + (float) $hargaWifi;

            $penghuniJadwal = (object) [
                'id_penghuni'   => $id_penghuni,
                'id_kamar'      => $request->id_kamar,
                'tanggal_masuk' => $request->tanggal_masuk,
                'pakai_wifi'    => $pakaiWifi,
            ];
            $periodeBulan = (int) date('n', strtotime($request->tanggal_masuk));
            $periodeTahun = (int) date('Y', strtotime($request->tanggal_masuk));
            $jatuhTempo   = $service->tanggalJatuhTempo($penghuniJadwal, $periodeBulan, $periodeTahun)->toDateString();

            DB::table('pembayaran')->insert([
                'id_penghuni'   => $id_penghuni,
                'periode_bulan' => $periodeBulan,
                'periode_tahun' => $periodeTahun,
                'tagihan_sewa'  => (float) $room->harga_sewa,
                'tagihan_wifi'  => (float) $hargaWifi,
                'total_tagihan' => $total,
                'tanggal_jatuh_tempo' => $jatuhTempo,
                'status'        => 'belum_lunas',
                'created_at'    => now(),
            ]);

            DB::commit();
            return redirect('admin/penghuni')->with('success', 'Penghuni baru berhasil ditambahkan dan tagihan pertama telah dibuat.');
        } catch (\Throwable $e) {
            DB::rollBack();
            report($e);
            return back()->withInput()->with('error', 'Gagal menambah data penghuni. Silakan coba lagi.');
        }
    }

    public function edit($id)
    {
        $penghuni = DB::table('penghuni as p')
            ->join('users as u', 'p.id_user', '=', 'u.id_user')
            ->join('kamar as k', 'p.id_kamar', '=', 'k.id_kamar')
            ->select(
                'p.*', 'u.nama_lengkap', 'k.kode_kamar',
                'p.pakai_wifi'
            )
            ->where('p.id_penghuni', $id)
            ->first();

        if (!$penghuni) {
            return redirect('admin/penghuni')->with('error', 'Data tidak ditemukan!');
        }

        $kamars = DB::table('kamar')
            ->where('status', 'tersedia')
            ->orWhere('id_kamar', $penghuni->id_kamar)
            ->select('id_kamar', 'kode_kamar')
            ->get();

        return view('admin.edit_penghuni', compact('penghuni', 'kamars'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'id_kamar' => 'required|exists:kamar,id_kamar',
            'tanggal_masuk' => 'required|date',
            'tanggal_keluar' => 'required|date',
            'status' => 'required|in:aktif,keluar'
        ]);

        $penghuni = DB::table('penghuni')->where('id_penghuni', $id)->first();

        try {
            DB::beginTransaction();
            $destination = DB::table('kamar')->where('id_kamar', $request->id_kamar)->lockForUpdate()->first();
            if (!$destination || ($request->id_kamar != $penghuni->id_kamar && $destination->status !== 'tersedia')) {
                DB::rollBack();
                return back()->withInput()->with('error', 'Kamar tujuan tidak tersedia.');
            }

            DB::table('penghuni')->where('id_penghuni', $id)->update([
                'id_kamar' => $request->id_kamar,
                'tanggal_masuk' => $request->tanggal_masuk,
                'tanggal_keluar' => $request->tanggal_keluar,
                'status' => $request->status, 'pakai_wifi' => $request->boolean('wifi')
            ]);

            if ($request->id_kamar != $penghuni->id_kamar) {
                DB::table('kamar')->where('id_kamar', $penghuni->id_kamar)->update(['status' => 'tersedia']);
                DB::table('kamar')->where('id_kamar', $request->id_kamar)->update(['status' => 'ditempati']);
            }

            if ($request->status === 'keluar') {
                DB::table('kamar')->where('id_kamar', $request->id_kamar)->update(['status' => 'tersedia']);
            }

            $penghuniTerbaru = DB::table('penghuni')->where('id_penghuni', $id)->first();

            if ($penghuniTerbaru) {
                app(TagihanService::class)->perbaruiJatuhTempo($penghuniTerbaru);
            }

            DB::commit();
            return redirect('admin/penghuni')->with('success', 'Data penghuni berhasil diperbarui!');
        } catch (\Throwable $e) {
            DB::rollBack();
            report($e);
            return back()->withInput()->with('error', 'Gagal memperbarui data penghuni. Silakan coba lagi.');
        }
    }

    public function destroy($id)
    {
        try {
            DB::beginTransaction();
            
            $id_kamar = DB::table('penghuni')->where('id_penghuni', $id)->value('id_kamar');
            
            DB::table('penghuni')->where('id_penghuni', $id)->delete();
            
            if ($id_kamar) {
                DB::table('kamar')->where('id_kamar', $id_kamar)->update(['status' => 'tersedia']);
            }

            DB::commit();
            return redirect('admin/penghuni')->with('success', 'Data Penghuni berhasil dihapus dan Kamar kembali tersedia!');
        } catch (\Throwable $e) {
            DB::rollBack();
            report($e);
            return redirect('admin/penghuni')->with('error', 'Gagal menghapus data penghuni. Silakan coba lagi.');
        }
    }
}
