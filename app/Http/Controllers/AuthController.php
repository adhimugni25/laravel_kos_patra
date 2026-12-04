<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    public function showLogin(Request $request)
    {
        if (Auth::check()) {
            return Auth::user()->role === 'admin' ? redirect('/admin/dashboard') : redirect('/dashboard');
        }

        // Simpan redirect_to jika ada
        if ($request->has('redirect_to')) {
            $request->session()->put('redirect_after_login', $request->query('redirect_to'));
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $user = User::where('username', $request->username)->first();

        if ($user && Hash::check($request->password, $user->password)) {
            Auth::login($user);

            // Set session variables manual jika masih digunakan di view
            session([
                'id_user' => $user->id_user,
                'username' => $user->username,
                'role' => $user->role,
                'profil_lengkap' => $user->profil_lengkap,
                'nama_lengkap' => $user->nama_lengkap,
                'email' => $user->email,
                'foto_profil' => $user->foto_profil,
                'no_hp' => $user->no_hp ?? ''
            ]);

            if ($user->role === 'admin') {
                return redirect()->intended('/admin/dashboard');
            }

            $tujuan = session('redirect_after_login');
            session()->forget('redirect_after_login');

            if ($tujuan) {
                return redirect('/dashboard?page=' . $tujuan);
            }

            return redirect()->intended('/dashboard');
        }

        return back()->with('error', 'Username tidak ditemukan atau password salah!');
    }

    public function showRegister()
    {
        if (Auth::check()) {
            return Auth::user()->role === 'admin' ? redirect('/admin/dashboard') : redirect('/dashboard');
        }
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'username' => 'required|unique:users,username',
            'email' => 'required|email|unique:users,email',
            'password' => 'required',
            'konfirmasi_password' => 'required|same:password'
        ], [
            'username.unique' => 'Username atau Email tersebut sudah terdaftar!',
            'email.unique' => 'Username atau Email tersebut sudah terdaftar!',
            'konfirmasi_password.same' => 'Password dan Konfirmasi Password tidak cocok!'
        ]);

        User::create([
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'penyewa',
            'auth_provider' => 'local',
            'profil_lengkap' => 0
        ]);

        return back()->with('success', 'Pendaftaran berhasil! Silakan <a href="'.url('/login').'" class="alert-link">Login di sini</a>.');
    }

    public function googleLogin(Request $request)
    {
        $data = $request->json()->all();

        if (empty($data['google_id']) || empty($data['email'])) {
            return response()->json(['status' => 'error', 'message' => 'Data tidak lengkap.']);
        }

        $user = User::where('email', $data['email'])->orWhere('google_id', $data['google_id'])->first();

        if ($user) {
            // Update data jika perlu
            $user->update([
                'google_id' => $data['google_id'],
                'auth_provider' => 'google'
            ]);
        } else {
            // Buat user baru
            $user = User::create([
                'username' => strstr($data['email'], '@', true) . rand(100,999),
                'email' => $data['email'],
                'password' => '',
                'role' => 'penyewa',
                'auth_provider' => 'google',
                'profil_lengkap' => 0,
                'nama_lengkap' => $data['nama_lengkap'] ?? '',
                'foto_profil' => $data['foto_profil'] ?? '',
                'google_id' => $data['google_id']
            ]);
        }

        Auth::login($user);

        // Set sessions
        session([
            'id_user' => $user->id_user,
            'username' => $user->username,
            'role' => $user->role,
            'profil_lengkap' => $user->profil_lengkap,
            'nama_lengkap' => $user->nama_lengkap,
            'email' => $user->email,
            'foto_profil' => $user->foto_profil,
            'no_hp' => $user->no_hp ?? ''
        ]);

        $redirectUrl = url('/dashboard');
        if ($user->role === 'admin') {
            $redirectUrl = url('/admin/dashboard');
        } else {
            $tujuan = session('redirect_after_login');
            session()->forget('redirect_after_login');
            if ($tujuan) {
                $redirectUrl = url('/dashboard?page=' . $tujuan);
            }
        }

        return response()->json([
            'status' => 'success',
            'redirect' => $redirectUrl
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}
