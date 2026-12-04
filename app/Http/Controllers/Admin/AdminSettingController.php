<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminSettingController extends Controller
{
    public function index()
    {
        $admin = DB::table('users')->where('id_user', Auth::id())->first();
        return view('admin.pengaturan', compact('admin'));
    }

    public function update(Request $request)
    {
        $id_user = Auth::id();
        $admin = DB::table('users')->where('id_user', $id_user)->first();

        $username_baru = trim($request->username);
        $password_lama = $request->password_lama;
        $password_baru = $request->password_baru;
        $konfirmasi = $request->konfirmasi_password;

        // Validasi password lama
        if (!Hash::check($password_lama, $admin->password) && $password_lama !== $admin->password) {
            return back()->with('error', 'Password lama yang Anda masukkan salah!');
        }

        // Cek apakah username sudah dipakai orang lain
        $cek = DB::table('users')->where('username', $username_baru)->where('id_user', '!=', $id_user)->exists();
        if ($cek) {
            return back()->with('error', 'Username tersebut sudah digunakan oleh akun lain!');
        }

        if (!empty($password_baru)) {
            if ($password_baru !== $konfirmasi) {
                return back()->with('error', 'Konfirmasi password baru tidak cocok!');
            }
            DB::table('users')->where('id_user', $id_user)->update([
                'username' => $username_baru,
                'password' => Hash::make($password_baru),
            ]);
        } else {
            DB::table('users')->where('id_user', $id_user)->update([
                'username' => $username_baru,
            ]);
        }

        return back()->with('success', 'Pengaturan akun berhasil diperbarui!');
    }
}
