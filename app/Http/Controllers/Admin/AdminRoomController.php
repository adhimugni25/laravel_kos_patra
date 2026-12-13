<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AdminRoomController extends Controller
{
    public function index(Request $request)
    {
        $q      = trim((string) $request->query('q', ''));
        $status = (string) $request->query('status', '');
        $gedung = (string) $request->query('gedung', '');

        $base = DB::table('kamar as k')
            ->leftJoin('penghuni as p', function ($join) {
                $join->on('k.id_kamar', '=', 'p.id_kamar')
                    ->where('p.status', '=', 'aktif');
            })
            ->leftJoin('users as u', 'p.id_user', '=', 'u.id_user');

        $select = [
            'k.id_kamar', 'k.kode_kamar', 'k.lantai', 'k.status', 'k.harga_sewa',
            'k.nama_gedung', 'k.kode_gedung',
            'k.jenis_kelamin_gedung as gender_gedung',
            'u.jenis_kelamin as gender_penghuni',
            'u.nama_lengkap as nama_penghuni',
        ];

        // Seluruh kamar dipakai untuk denah visual (tidak dipotong pagination).
        $semua_kamar = (clone $base)
            ->select($select)
            ->orderBy('k.kode_gedung')
            ->orderBy('k.lantai')
            ->orderBy('k.kode_kamar')
            ->get();

        $data_kamar = (clone $base)
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($w) use ($q) {
                    $w->where('k.kode_kamar', 'like', '%' . $q . '%')
                        ->orWhere('k.nama_gedung', 'like', '%' . $q . '%')
                        ->orWhere('u.nama_lengkap', 'like', '%' . $q . '%');
                });
            })
            ->when(in_array($status, ['tersedia', 'dipesan', 'ditempati', 'maintenance'], true), function ($query) use ($status) {
                $query->where('k.status', $status);
            })
            ->when($gedung !== '', function ($query) use ($gedung) {
                $query->where('k.kode_gedung', $gedung);
            })
            ->select($select)
            ->orderBy('k.kode_gedung')
            ->orderBy('k.lantai')
            ->orderBy('k.kode_kamar')
            ->paginate(20)
            ->withQueryString();

        $gedung_list = DB::table('kamar')
            ->select('kode_gedung', 'nama_gedung')
            ->distinct()
            ->orderBy('kode_gedung')
            ->get();

        return view('admin.kamar', compact('data_kamar', 'semua_kamar', 'gedung_list', 'q', 'status', 'gedung'));
    }

    public function create()
    {
        $gedung = DB::table('kamar')
            ->select('kode_gedung', 'nama_gedung')
            ->distinct()
            ->orderBy('kode_gedung', 'asc')
            ->get();

        return view('admin.tambah_kamar', compact('gedung'));
    }

    public function store(Request $request)
    {
        $request->merge(['kode_gedung' => strtoupper(trim((string) $request->input('kode_gedung')))]);

        $rules = [
            'building_mode' => 'required|in:existing,new',
            'kode_kamar' => 'required|unique:kamar,kode_kamar',
            'kode_gedung' => 'required|string|max:10',
            'lantai' => 'required|integer|min:1',
            'nomor_urut' => 'required|integer|min:1',
            'harga_sewa' => 'required|numeric|min:0',
            'status' => 'required|in:tersedia,dipesan,ditempati,maintenance',
        ];

        $mode = $request->input('building_mode');

        if ($mode === 'existing') {
            $rules['kode_gedung'] .= '|exists:kamar,kode_gedung';
        } else {
            $rules['nama_gedung'] = 'required|string|max:50';
            $rules['jenis_kelamin_gedung'] = 'required|in:L,P,Umum';
        }

        $request->validate($rules);

        if ($mode === 'new' && DB::table('kamar')->where('kode_gedung', $request->kode_gedung)->exists()) {
            throw ValidationException::withMessages([
                'kode_gedung' => 'Kode gedung sudah digunakan.',
            ]);
        }

        $building = DB::table('kamar')->where('kode_gedung', $request->kode_gedung)->first();

        $namaGedung = $mode === 'existing'
            ? $building->nama_gedung
            : $request->nama_gedung;

        $jenisKelamin = $mode === 'existing'
            ? $building->jenis_kelamin_gedung
            : $request->jenis_kelamin_gedung;

        try {
            DB::table('kamar')->insert([
                'kode_kamar' => $request->kode_kamar,
                'kode_gedung' => $request->kode_gedung,
                'nama_gedung' => $namaGedung,
                'jenis_kelamin_gedung' => $jenisKelamin,
                'lantai' => $request->lantai,
                'nomor_urut' => $request->nomor_urut,
                'harga_sewa' => $request->harga_sewa,
                'status' => $request->status,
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

        $gedung = DB::table('kamar')
            ->select('kode_gedung', 'nama_gedung')
            ->distinct()
            ->orderBy('kode_gedung', 'asc')
            ->get();

        return view('admin.edit_kamar', compact('kamar', 'gedung'));
    }

    public function update(Request $request, $id)
    {
        $request->merge(['kode_gedung' => strtoupper(trim((string) $request->input('kode_gedung')))]);

        $request->validate([
            'kode_gedung' => 'required|string|max:10|exists:kamar,kode_gedung',
            'kode_kamar' => 'required|unique:kamar,kode_kamar,' . $id . ',id_kamar',
            'lantai' => 'required|integer|min:1',
            'nomor_urut' => 'required|integer|min:1',
            'harga_sewa' => 'required|numeric|min:0',
            'status' => 'required|in:tersedia,dipesan,ditempati,maintenance',
        ]);

        $kamar = DB::table('kamar')->where('id_kamar', $id)->first();

        if (!$kamar) {
            return redirect('admin/kamar')->with('error', 'Data kamar tidak ditemukan!');
        }

        if (in_array($kamar->status, ['ditempati', 'dipesan'], true) && $kamar->kode_gedung !== $request->kode_gedung) {
            return back()->withInput()->with('error', 'Kamar yang sedang dihuni atau dipesan tidak dapat dipindah gedung.');
        }

        $building = DB::table('kamar')->where('kode_gedung', $request->kode_gedung)->first();

        try {
            DB::table('kamar')->where('id_kamar', $id)->update([
                'kode_kamar' => $request->kode_kamar,
                'kode_gedung' => $request->kode_gedung,
                'nama_gedung' => $building->nama_gedung,
                'jenis_kelamin_gedung' => $building->jenis_kelamin_gedung,
                'lantai' => $request->lantai,
                'nomor_urut' => $request->nomor_urut,
                'harga_sewa' => $request->harga_sewa,
                'status' => $request->status,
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
