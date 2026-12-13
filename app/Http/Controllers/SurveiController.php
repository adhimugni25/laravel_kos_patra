<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SurveiController extends Controller
{
    /**
     * Form Jadwalkan Survei (dari beranda / halaman publik)
     * Setara dengan survei.php di native PHP
     */
    public function create()
    {
        $default_nama = '';
        $default_wave = '';

        if (auth()->check()) {
            $user = DB::table('users')->where('id_user', auth()->id())->first();
            if ($user) {
                $default_nama = $user->nama_lengkap ?? '';
                $no_hp = $user->no_hp ?? '';
                // Standardisasi tampilan nomor (+62)
                if (str_starts_with($no_hp, '62')) {
                    $no_hp = substr($no_hp, 2);
                } elseif (str_starts_with($no_hp, '0')) {
                    $no_hp = substr($no_hp, 1);
                }
                $default_wave = $no_hp;
            }
        }

        $alert_message = session('alert_message', '');
        $alert_type    = session('alert_type', '');

        return view('survei', compact('default_nama', 'default_wave', 'alert_message', 'alert_type'));
    }

    /**
     * Simpan jadwal survei ke database
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama'     => 'required|string|max:100',
            'whatsapp' => 'required|string|max:20',
            'tanggal'  => 'required|date|after_or_equal:today',
            'jam'      => 'required|date_format:H:i',
            'catatan'  => 'nullable|string|max:1000',
        ]);

        $whatsapp = $request->whatsapp;
        // Standardisasi format nomor WhatsApp ke 62
        if (str_starts_with($whatsapp, '0')) {
            $whatsapp = '62' . substr($whatsapp, 1);
        } elseif (!str_starts_with($whatsapp, '62')) {
            $whatsapp = '62' . $whatsapp;
        }

        try {
            DB::table('survei')->insert([
                'id_user'       => auth()->check() ? auth()->id() : null,
                'nama_pendaftar'=> $request->nama,
                'no_whatsapp'   => $whatsapp,
                'tanggal_survei'=> $request->tanggal,
                'jam_survei'    => $request->jam,
                'catatan'       => $request->catatan ?? '',
            ]);

            return redirect()->route('survei.create')
                ->with('alert_type', 'sukses')
                ->with('alert_message', 'Jadwal survei Anda berhasil disimpan! Admin kami akan segera menghubungi Anda.');
        } catch (\Throwable $e) {
            report($e);
            return redirect()->route('survei.create')
                ->withInput()
                ->with('alert_type', 'gagal')
                ->with('alert_message', 'Jadwal survei gagal disimpan. Silakan coba lagi atau hubungi admin.');
        }
    }
}
