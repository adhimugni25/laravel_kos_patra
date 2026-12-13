<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SurveiController extends Controller
{
    /**
     * Form Jadwalkan Survei (wajib login).
     */
    public function create()
    {
        $user = auth()->user();

        return view('survei', [
            'nama' => $user->nama_lengkap,
            'no_hp' => $user->no_hp,
            'alert_message' => session('alert_message', ''),
            'alert_type' => session('alert_type', ''),
        ]);
    }

    /**
     * Simpan jadwal survei ke database.
     */
    public function store(Request $request)
    {
        $user = auth()->user();

        $rules = [
            'tanggal' => 'required|date|after_or_equal:today',
            'jam' => 'required|date_format:H:i',
            'catatan' => 'nullable|string|max:1000',
        ];

        if (blank($user->nama_lengkap)) {
            $rules['nama'] = 'required|string|max:100';
        }
        if (blank($user->no_hp)) {
            $rules['no_hp'] = 'required|string|max:20';
        }

        $data = $request->validate($rules);

        DB::transaction(function () use ($user, $data) {
            $updates = [];
            if (blank($user->nama_lengkap)) {
                $updates['nama_lengkap'] = $data['nama'];
            }
            if (blank($user->no_hp)) {
                $updates['no_hp'] = $data['no_hp'];
            }
            if ($updates !== []) {
                DB::table('users')->where('id_user', $user->id_user)->update($updates);
            }

            DB::table('jadwal_survei')->insert([
                'id_user' => $user->id_user,
                'tanggal_survei' => $data['tanggal'],
                'jam_survei' => $data['jam'],
                'catatan' => $data['catatan'] ?? '',
                'status' => 'pending',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        });

        return redirect()->route('survei.create')
            ->with('alert_type', 'sukses')
            ->with('alert_message', 'Jadwal survei Anda berhasil disimpan! Admin kami akan segera menghubungi Anda.');
    }
}
