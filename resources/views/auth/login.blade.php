@extends('layouts.app')

@section('title', 'Login Admin - RochaSportEvent')

@section('content')
<style>
    .login-bg-wrapper {
        position: fixed;
        inset: 0;
        z-index: 1;
        background-image: url('{{ asset('images/bg-login.jpg') }}');
        background-position: center center;
        background-size: cover;
        background-repeat: no-repeat;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
        overflow-y: auto;
    }

    .login-bg-overlay {
        position: fixed;
        inset: 0;
        z-index: 2;
        background: rgba(15, 23, 42, 0.55);
        backdrop-filter: blur(2px);
    }

    .login-card {
        position: relative;
        z-index: 3;
        width: 100%;
        max-width: 420px;
        background: #ffffff;
        border-radius: 16px;
        padding: 32px 28px;
        box-shadow: 0 20px 45px rgba(0, 0, 0, 0.35);
    }

    .demo-cred-box {
        background-color: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 12px 14px;
        font-size: 0.875rem;
    }
</style>

<div class="login-bg-wrapper">
    <div class="login-bg-overlay"></div>

    <div class="login-card">
        <div class="text-center mb-4">
            <h3 class="fw-bold mb-1">Login Admin</h3>
            <div class="text-muted small">Rekayasa Web | SI UNPAM</div>
        </div>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    class="form-control @error('email') is-invalid @enderror"
                    placeholder="nama@gmail.com"
                    required
                    autofocus
                >
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input
                    id="password"
                    type="password"
                    name="password"
                    class="form-control @error('password') is-invalid @enderror"
                    required
                >
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary w-100">Login</button>
        </form>

        <div class="text-center mt-3">
            <a href="{{ route('home') }}" class="btn btn-outline-secondary btn-sm w-100 py-2 fw-medium">
                Kembali ke Beranda
            </a>
        </div>

        <hr class="my-3">

        <div class="demo-cred-box">
            <div class="fw-semibold text-dark mb-1">Informasi Akun Admin (Untuk Koreksi):</div>
            <div>Gmail: <strong>rizkycha@gmail.com</strong></div>
            <div>Password: <strong>Admin12345</strong></div>
        </div>
    </div>
</div>
@endsection