<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminTenantController extends Controller
{
    public function index()
    {
        $data_penghuni = DB::table('penghuni as p')
            ->join('users as u', 'p.id_user', '=', 'u.id_user')
            ->join('kamar as k', 'p.id_kamar', '=', 'k.id_kamar')
            ->select(
                'p.id_penghuni', 'p.tanggal_masuk', 'p.tanggal_keluar', 'p.status',
                'u.nama_lengkap', 'u.no_hp', 'u.jenis_kelamin',
                'k.kode_kamar',
                DB::raw('(SELECT COUNT(id) FROM fasilitas_tambahan_penghuni ftp WHERE ftp.id_penghuni = p.id_penghuni AND ftp.status = "aktif") AS pakai_wifi')
            )
            ->orderByDesc('p.tanggal_masuk')
            ->get();

        return view('admin.penghuni', compact('data_penghuni'));
    }

    public function create()
    {
        $users = DB::table('users')
            ->whereNotIn('id_user', function($query) {
                $query->select('id_user')->from('penghuni')->where('status', 'aktif');
            })
            ->select('id_user', 'nama_lengkap')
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
            'id_user' => 'required',
            'id_kamar' => 'required',
            'tanggal_masuk' => 'required|date',
            'tanggal_keluar' => 'required|date'
        ]);

        try {
            DB::beginTransaction();

            $id_penghuni = DB::table('penghuni')->insertGetId([
                'id_user' => $request->id_user,
                'id_kamar' => $request->id_kamar,
                'tanggal_masuk' => $request->tanggal_masuk,
                'tanggal_keluar' => $request->tanggal_keluar,
                'status' => 'aktif'
            ]);

            DB::table('kamar')->where('id_kamar', $request->id_kamar)->update(['status' => 'terisi']);

            if ($request->has('wifi')) {
                DB::table('fasilitas_tambahan_penghuni')->insert([
                    'id_penghuni' => $id_penghuni,
                    'id_fasilitas' => 1,
                    'tanggal_aktif' => $request->tanggal_masuk,
                    'tanggal_nonaktif' => $request->tanggal_keluar,
                    'status' => 'aktif'
                ]);
            }

            DB::commit();
            return redirect('admin/penghuni')->with('success', 'Penghuni baru berhasil ditambahkan!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Gagal menambah data: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        $penghuni = DB::table('penghuni as p')
            ->join('users as u', 'p.id_user', '=', 'u.id_user')
            ->join('kamar as k', 'p.id_kamar', '=', 'k.id_kamar')
            ->select(
                'p.*', 'u.nama_lengkap', 'k.kode_kamar',
                DB::raw('(SELECT COUNT(*) FROM fasilitas_tambahan_penghuni ftp WHERE ftp.id_penghuni = p.id_penghuni AND ftp.status = "aktif") as pakai_wifi')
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
            'id_kamar' => 'required',
            'tanggal_masuk' => 'required|date',
            'tanggal_keluar' => 'required|date',
            'status' => 'required'
        ]);

        $penghuni = DB::table('penghuni')->where('id_penghuni', $id)->first();

        try {
            DB::beginTransaction();

            DB::table('penghuni')->where('id_penghuni', $id)->update([
                'id_kamar' => $request->id_kamar,
                'tanggal_masuk' => $request->tanggal_masuk,
                'tanggal_keluar' => $request->tanggal_keluar,
                'status' => $request->status
            ]);

            if ($request->id_kamar != $penghuni->id_kamar) {
                DB::table('kamar')->where('id_kamar', $penghuni->id_kamar)->update(['status' => 'tersedia']);
                DB::table('kamar')->where('id_kamar', $request->id_kamar)->update(['status' => 'terisi']);
            }

            if ($request->status === 'keluar') {
                DB::table('kamar')->where('id_kamar', $request->id_kamar)->update(['status' => 'tersedia']);
                DB::table('fasilitas_tambahan_penghuni')
                    ->where('id_penghuni', $id)
                    ->update([
                        'status' => 'nonaktif',
                        'tanggal_nonaktif' => now()
                    ]);
            } else {
                DB::table('fasilitas_tambahan_penghuni')->where('id_penghuni', $id)->delete();
                if ($request->has('wifi')) {
                    DB::table('fasilitas_tambahan_penghuni')->insert([
                        'id_penghuni' => $id,
                        'id_fasilitas' => 1,
                        'tanggal_aktif' => $request->tanggal_masuk,
                        'tanggal_nonaktif' => $request->tanggal_keluar,
                        'status' => 'aktif'
                    ]);
                }
            }

            DB::commit();
            return redirect('admin/penghuni')->with('success', 'Data penghuni berhasil diperbarui!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Gagal memperbarui data: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            DB::beginTransaction();
            
            $id_kamar = DB::table('penghuni')->where('id_penghuni', $id)->value('id_kamar');
            
            DB::table('fasilitas_tambahan_penghuni')->where('id_penghuni', $id)->delete();
            DB::table('penghuni')->where('id_penghuni', $id)->delete();
            
            if ($id_kamar) {
                DB::table('kamar')->where('id_kamar', $id_kamar)->update(['status' => 'tersedia']);
            }

            DB::commit();
            return redirect('admin/penghuni')->with('success', 'Data Penghuni berhasil dihapus dan Kamar kembali tersedia!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect('admin/penghuni')->with('error', 'Gagal menghapus data: ' . $e->getMessage());
        }
    }
}
