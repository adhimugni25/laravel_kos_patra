<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    private const MAX_ATTEMPTS = 5;
    private const BASE_LOCK_SECONDS = 10;
    private const MAX_LOCK_SECONDS = 3600;

    public function showLogin(Request $request)
    {
        if (Auth::check()) {
            return Auth::user()->role === 'admin' ? redirect('/admin/dashboard') : redirect('/dashboard');
        }

        // Hanya izinkan tujuan redirect yang dikenal.
        $allowed = ['pilihan_kamar', 'survei', 'tagihan', 'status_sewa', 'profil'];
        $tujuan = $request->query('redirect_to');
        if ($tujuan && in_array($tujuan, $allowed, true)) {
            $request->session()->put('redirect_after_login', $tujuan);
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string|max:50',
            'password' => 'required|string',
        ]);

        $key      = $this->throttleKey($request);
        $lockSecs = $this->lockedSeconds($key);

        if ($lockSecs > 0) {
            return back()
                ->withInput($request->only('username'))
                ->with('error', $this->lockMessage($lockSecs));
        }

        $user = User::where('username', $request->username)->first();

        if ($user && Hash::check($request->password, $user->password)) {
            Cache::forget($key . ':fails');

            Auth::login($user, $request->boolean('remember'));
            $request->session()->regenerate();

            session([
                'id_user'        => $user->id_user,
                'username'       => $user->username,
                'role'           => $user->role,
                'profil_lengkap' => $user->profil_lengkap,
                'nama_lengkap'   => $user->nama_lengkap,
                'email'          => $user->email,
                'foto_profil'    => $user->foto_profil,
                'no_hp'          => $user->no_hp ?? '',
            ]);

            if ($user->role === 'admin') {
                return redirect()->intended('/admin/dashboard');
            }

            $tujuan = session('redirect_after_login');
            session()->forget('redirect_after_login');

            if ($tujuan) {
                return redirect($this->targetUrl($tujuan));
            }

            return redirect()->intended('/dashboard');
        }

        // Catat kegagalan login dan terapkan jeda bertingkat.
        $fails = $this->registerFailedAttempt($key);
        $lockSecs = $this->lockedSeconds($key);

        if ($lockSecs > 0) {
            return back()
                ->withInput($request->only('username'))
                ->with('error', $this->lockMessage($lockSecs));
        }

        $remaining = self::MAX_ATTEMPTS - ($fails % self::MAX_ATTEMPTS);

        return back()
            ->withInput($request->only('username'))
            ->with('error', 'Username atau password salah. Sisa percobaan sebelum akun dikunci sementara: ' . $remaining . '.');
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
            'username'            => 'required|string|min:3|max:50|alpha_dash|unique:users,username',
            'email'               => 'required|email|max:100|unique:users,email',
            'password'            => 'required|string|min:8',
            'konfirmasi_password' => 'required|same:password',
        ], [
            'username.unique'         => 'Username tersebut sudah terdaftar!',
            'username.alpha_dash'     => 'Username hanya boleh berisi huruf, angka, titik, garis bawah, dan tanda hubung.',
            'email.unique'            => 'Email tersebut sudah terdaftar!',
            'konfirmasi_password.same' => 'Password dan Konfirmasi Password tidak cocok!',
        ]);

        User::create([
            'username'       => $request->username,
            'email'          => $request->email,
            'password'       => Hash::make($request->password),
            'role'           => 'penyewa',
            'auth_provider'  => 'local',
            'profil_lengkap' => 0,
        ]);

        return back()->with('success', 'Pendaftaran berhasil! Silakan masuk menggunakan akun baru Anda.');
    }

    public function redirectGoogle()
    {
        $clientId = config('services.google.client_id');
        $secret   = config('services.google.client_secret');

        if (!$clientId || !$secret) {
            return redirect()->route('login')->with('error', 'Login dengan Google belum dikonfigurasi oleh admin. Silakan gunakan username dan password.');
        }

        $state = Str::random(40);
        session(['google_oauth_state' => $state]);

        $query = http_build_query([
            'client_id'     => $clientId,
            'redirect_uri'  => route('auth.google.callback'),
            'response_type' => 'code',
            'scope'         => 'openid email profile',
            'state'         => $state,
            'prompt'        => 'select_account',
        ]);

        return redirect('https://accounts.google.com/o/oauth2/v2/auth?' . $query);
    }

    public function handleGoogleCallback(Request $request)
    {
        if ($request->filled('error')) {
            return redirect()->route('login')->with('error', 'Login Google dibatalkan.');
        }

        $state = session()->pull('google_oauth_state');
        if (!$state || !hash_equals($state, (string) $request->query('state'))) {
            return redirect()->route('login')->with('error', 'Sesi login Google tidak valid. Silakan coba lagi.');
        }

        $code = $request->query('code');
        if (!$code) {
            return redirect()->route('login')->with('error', 'Kode otorisasi Google tidak ditemukan.');
        }

        try {
            $tokenResponse = Http::asForm()->post('https://oauth2.googleapis.com/token', [
                'code'          => $code,
                'client_id'     => config('services.google.client_id'),
                'client_secret' => config('services.google.client_secret'),
                'redirect_uri'  => route('auth.google.callback'),
                'grant_type'    => 'authorization_code',
            ]);

            if ($tokenResponse->failed()) {
                report(new \RuntimeException('Google token exchange failed: ' . $tokenResponse->body()));

                return redirect()->route('login')->with('error', 'Gagal menghubungi layanan Google. Silakan coba lagi.');
            }

            $accessToken = $tokenResponse->json('access_token');

            $profile = Http::withToken($accessToken)
                ->get('https://www.googleapis.com/oauth2/v3/userinfo');

            if ($profile->failed() || !$profile->json('email')) {
                return redirect()->route('login')->with('error', 'Data akun Google tidak lengkap.');
            }

            $email  = $profile->json('email');
            $google = $profile->json('sub');

            $user = User::where('google_id', $google)->orWhere('email', $email)->first();

            if ($user) {
                $user->update([
                    'google_id'     => $user->google_id ?: $google,
                    'auth_provider' => 'google',
                    'foto_profil'   => $user->foto_profil ?: $profile->json('picture'),
                    'nama_lengkap'  => $user->nama_lengkap ?: $profile->json('name'),
                ]);
            } else {
                $username = Str::slug(Str::before($email, '@'), '_');
                $username = Str::limit($username ?: 'user', 40, '');
                $base     = $username;
                $i        = 1;
                while (User::where('username', $username)->exists()) {
                    $username = $base . $i++;
                }

                $user = User::create([
                    'username'       => $username,
                    'email'          => $email,
                    'password'       => Hash::make(Str::random(32)),
                    'role'           => 'penyewa',
                    'auth_provider'  => 'google',
                    'profil_lengkap' => 0,
                    'nama_lengkap'   => $profile->json('name'),
                    'foto_profil'    => $profile->json('picture'),
                    'google_id'      => $google,
                ]);
            }

            Auth::login($user);
            $request->session()->regenerate();

            session([
                'id_user'        => $user->id_user,
                'username'       => $user->username,
                'role'           => $user->role,
                'profil_lengkap' => $user->profil_lengkap,
                'nama_lengkap'   => $user->nama_lengkap,
                'email'          => $user->email,
                'foto_profil'    => $user->foto_profil,
                'no_hp'          => $user->no_hp ?? '',
            ]);

            if ($user->role === 'admin') {
                return redirect('/admin/dashboard');
            }

            $tujuan = session('redirect_after_login');
            session()->forget('redirect_after_login');

            return redirect($tujuan ? $this->targetUrl($tujuan) : '/dashboard');
        } catch (\Throwable $e) {
            report($e);

            return redirect()->route('login')->with('error', 'Terjadi kesalahan saat login Google. Silakan coba lagi.');
        }
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }

    private function throttleKey(Request $request): string
    {
        return 'login:' . Str::lower((string) $request->input('username')) . '|' . $request->ip();
    }

    /**
     * Ubah kunci redirect yang diizinkan menjadi URL tujuan sebenarnya.
     */
    private function targetUrl(string $key): string
    {
        return match ($key) {
            'pilihan_kamar' => url('/pilihan-kamar'),
            'survei'        => url('/survei'),
            'tagihan'       => url('/tagihan'),
            'status_sewa'   => url('/status-sewa'),
            'profil'        => url('/profil'),
            default         => url('/dashboard'),
        };
    }

    private function lockedSeconds(string $key): int
    {
        $until = (int) Cache::get($key . ':lock', 0);

        return max(0, $until - time());
    }

    private function registerFailedAttempt(string $key): int
    {
        Cache::add($key . ':fails', 0, now()->addDay());
        $fails = (int) Cache::increment($key . ':fails');

        if ($fails > 0 && $fails % self::MAX_ATTEMPTS === 0) {
            // Kelipatan 5: 10 detik, lalu 20, 40, 80, ... (dikali 2 setiap tingkat).
            $level   = intdiv($fails, self::MAX_ATTEMPTS);
            $seconds = min(self::MAX_LOCK_SECONDS, self::BASE_LOCK_SECONDS * (2 ** ($level - 1)));
            Cache::put($key . ':lock', now()->addSeconds($seconds)->timestamp, now()->addSeconds($seconds + 300));
        }

        return $fails;
    }

    private function lockMessage(int $seconds): string
    {
        if ($seconds < 60) {
            return 'Terlalu banyak percobaan login. Silakan tunggu ' . $seconds . ' detik sebelum mencoba lagi.';
        }

        $minutes = (int) ceil($seconds / 60);

        return 'Terlalu banyak percobaan login. Silakan tunggu ' . $minutes . ' menit (' . $seconds . ' detik) sebelum mencoba lagi.';
    }
}
