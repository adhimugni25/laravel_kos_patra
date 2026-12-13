<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminRoomController extends Controller
{
    public function index(Request $request)
    {
        $q      = trim((string) $request->query('q', ''));
        $status = (string) $request->query('status', '');
        $gedung = (string) $request->query('gedung', '');

        $base = DB::table('kamar as k')
            ->leftJoin('gedung as g', 'k.id_gedung', '=', 'g.id_gedung')
            ->leftJoin('penghuni as p', function ($join) {
                $join->on('k.id_kamar', '=', 'p.id_kamar')
                    ->where('p.status', '=', 'aktif');
            })
            ->leftJoin('users as u', 'p.id_user', '=', 'u.id_user');

        $select = [
            'k.id_kamar', 'k.kode_kamar', 'k.lantai', 'k.status', 'k.harga_sewa',
            'g.nama_gedung', 'g.kode_gedung',
            'g.jenis_kelamin as gender_gedung',
            'u.jenis_kelamin as gender_penghuni',
            'u.nama_lengkap as nama_penghuni',
        ];

        // Seluruh kamar dipakai untuk denah visual (tidak dipotong pagination).
        $semua_kamar = (clone $base)
            ->select($select)
            ->orderBy('g.kode_gedung')
            ->orderBy('k.lantai')
            ->orderBy('k.kode_kamar')
            ->get();

        $data_kamar = (clone $base)
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($w) use ($q) {
                    $w->where('k.kode_kamar', 'like', '%' . $q . '%')
                        ->orWhere('g.nama_gedung', 'like', '%' . $q . '%')
                        ->orWhere('u.nama_lengkap', 'like', '%' . $q . '%');
                });
            })
            ->when(in_array($status, ['tersedia', 'dipesan', 'ditempati', 'maintenance'], true), function ($query) use ($status) {
                $query->where('k.status', $status);
            })
            ->when($gedung !== '', function ($query) use ($gedung) {
                $query->where('k.id_gedung', (int) $gedung);
            })
            ->select($select)
            ->orderBy('g.kode_gedung')
            ->orderBy('k.lantai')
            ->orderBy('k.kode_kamar')
            ->paginate(20)
            ->withQueryString();

        $gedung_list = DB::table('gedung')->orderBy('kode_gedung')->get();

        return view('admin.kamar', compact('data_kamar', 'semua_kamar', 'gedung_list', 'q', 'status', 'gedung'));
    }

    public function create()
    {
        $gedung = DB::table('gedung')->orderBy('kode_gedung', 'asc')->get();
        return view('admin.tambah_kamar', compact('gedung'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_kamar' => 'required',
            'id_gedung' => 'required|exists:gedung,id_gedung',
            'lantai' => 'required|integer|min:1',
            'nomor_urut' => 'required|integer|min:1',
            'harga_sewa' => 'required|numeric|min:0',
            'status' => 'required|in:tersedia,dipesan,ditempati,maintenance'
        ]);

        try {
            DB::table('kamar')->insert([
                'kode_kamar' => $request->kode_kamar,
                'id_gedung' => $request->id_gedung,
                'lantai' => $request->lantai,
                'nomor_urut' => $request->nomor_urut,
                'harga_sewa' => $request->harga_sewa,
                'status' => $request->status
            ]);
            return redirect('admin/kamar')->with('success', 'Kamar baru berhasil ditambahkan!');
        } catch (\Throwable $e) {
            report($e);
            return back()->withInput()->with('error', 'Gagal menambahkan kamar. Silakan periksa kembali data yang diisi.');
        }
    }

    public function edit($id)
    {
        $kamar = DB::table('kamar')->where('id_kamar', $id)->first();
        if (!$kamar) {
            return redirect('admin/kamar')->with('error', 'Data kamar tidak ditemukan!');
        }
        $gedung = DB::table('gedung')->orderBy('kode_gedung', 'asc')->get();
        return view('admin.edit_kamar', compact('kamar', 'gedung'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'kode_kamar' => 'required',
            'id_gedung' => 'required|exists:gedung,id_gedung',
            'lantai' => 'required|integer|min:1',
            'nomor_urut' => 'required|integer|min:1',
            'harga_sewa' => 'required|numeric|min:0',
            'status' => 'required|in:tersedia,dipesan,ditempati,maintenance'
        ]);

        try {
            DB::table('kamar')->where('id_kamar', $id)->update([
                'kode_kamar' => $request->kode_kamar,
                'id_gedung' => $request->id_gedung,
                'lantai' => $request->lantai,
                'nomor_urut' => $request->nomor_urut,
                'harga_sewa' => $request->harga_sewa,
                'status' => $request->status
            ]);
            return redirect('admin/kamar')->with('success', 'Data kamar berhasil diperbarui!');
        } catch (\Throwable $e) {
            report($e);
            return back()->withInput()->with('error', 'Gagal memperbarui data kamar. Silakan coba lagi.');
        }
    }

    public function destroy($id)
    {
        try {
            $statusKamar = DB::table('kamar')->where('id_kamar', $id)->value('status');

            if ($statusKamar === 'ditempati' || $statusKamar === 'dipesan') {
                return redirect('admin/kamar')->with('error', 'Gagal! Kamar sedang dihuni atau dipesan.');
            }

            DB::table('kamar')->where('id_kamar', $id)->delete();
            return redirect('admin/kamar')->with('success', 'Data Kamar berhasil dihapus!');
        } catch (\Throwable $e) {
            report($e);
            return redirect('admin/kamar')->with('error', 'Gagal menghapus data kamar. Silakan coba lagi.');
        }
    }
}
