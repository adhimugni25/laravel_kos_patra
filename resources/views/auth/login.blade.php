@extends('layouts.auth')

@section('title', 'Masuk - Kosan Patra')
@section('google_btn_text', 'Masuk dengan Google')

@section('content')
<div class="auth-wrapper">
    <div class="auth-card">
        <div class="auth-logo">
            <img src="{{ asset('Assets/img/logo.jpg') }}" alt="Logo Kosan Patra"
                onerror="this.outerHTML='<h3 class=\'text-primary fw-bold\'>Kosan Patra</h3>'">
        </div>

        <h4 class="text-center mb-4">Selamat Datang Kembali</h4>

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

        <form action="{{ url('/login') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-control" required
                    placeholder="Masukkan username Anda" value="{{ old('username') }}">
            </div>
            <div class="mb-4">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required
                    placeholder="Masukkan password Anda">
            </div>
            <button type="submit" class="btn btn-primary-custom w-100 mb-3">Masuk</button>
        </form>

        @if(config('services.google.client_id') && config('services.google.client_secret'))
            <div class="auth-divider">ATAU</div>
            <a href="{{ route('auth.google') }}" class="btn btn-google w-100 mb-3 d-flex align-items-center justify-content-center gap-2">
                <img src="https://www.svgrepo.com/show/475656/google-color.svg" width="20" alt="Logo Google">
                @yield('google_btn_text', 'Masuk dengan Google')
            </a>
        @endif

        <p class="text-center text-muted mb-0">
            Belum punya akun? <a href="{{ url('/register') }}" class="text-decoration-none">Daftar sekarang</a>
        </p>
    </div>
</div>
@endsection
