@extends('layouts.auth')

@section('title', 'Daftar Akun - Kosan Patra')
@section('google_btn_text', 'Daftar dengan Google')

@section('content')
<div class="auth-wrapper">
    <div class="auth-card">
        <div class="auth-logo">
            <img src="{{ asset('Assets/img/logo.jpg') }}" alt="Logo Kosan Patra"
                onerror="this.outerHTML='<h3 class=\'text-primary fw-bold\'>Kosan Patra</h3>'">
        </div>

        <h4 class="text-center mb-4">Buat Akun Baru</h4>

        @if (session('error'))
            <div class="alert alert-danger" role="alert">{{ session('error') }}</div>
        @endif
        @if (session('success'))
            <div class="alert alert-success" role="alert">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ url('/register') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-control" required placeholder="Pilih username unik" value="{{ old('username') }}">
            </div>
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" required placeholder="nama@email.com" value="{{ old('email') }}">
            </div>
            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required placeholder="Buat password">
            </div>
            <div class="mb-4">
                <label class="form-label">Konfirmasi Password</label>
                <input type="password" name="konfirmasi_password" class="form-control" required
                    placeholder="Ketik ulang password">
            </div>

            <button type="submit" class="btn btn-primary-custom w-100 mb-3">Daftar Sekarang</button>
        </form>

        @if(config('services.google.client_id') && config('services.google.client_secret'))
            <div class="auth-divider">ATAU</div>
            <a href="{{ route('auth.google') }}" class="btn btn-google w-100 mb-3 d-flex align-items-center justify-content-center gap-2">
                <img src="https://www.svgrepo.com/show/475656/google-color.svg" width="20" alt="Logo Google">
                @yield('google_btn_text', 'Daftar dengan Google')
            </a>
        @endif

        <p class="text-center text-muted mb-0">Sudah punya akun? <a href="{{ url('/login') }}"
                class="text-decoration-none">Masuk di sini</a></p>
    </div>
</div>
@endsection
