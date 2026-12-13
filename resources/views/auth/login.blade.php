@extends('layouts.app')

@section('content')

<style>
    body {
        margin: 0;
        background: #eef2ff;
    }

    .login-page {
        min-height: 85vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 30px 15px;
        background: linear-gradient(135deg, #dbeafe, #ede9fe);
    }

    .login-card {
        width: 100%;
        max-width: 430px;
        background: white;
        padding: 40px;
        border-radius: 22px;
        box-shadow: 0 15px 45px rgba(0,0,0,.10);
    }

    .login-icon {
        font-size: 40px;
        color: #4f46e5;
    }

    .login-button {
        background: #4f46e5;
        color: white;
        border: none;
        padding: 12px;
        border-radius: 10px;
    }

    .login-button:hover {
        background: #3730a3;
        color: white;
    }
</style>

<div class="login-page">
    <div class="login-card">

        <div class="text-center mb-4">
            <div class="login-icon">
                <i class="bi bi-hexagon-fill"></i>
            </div>

            <h3>Welcome Back!</h3>
            <p class="text-muted">Login untuk mengakses Data Master</p>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('login.authenticate') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="email" class="form-label">Email Address</label>

                <input
                    type="email"
                    name="email"
                    id="email"
                    class="form-control @error('email') is-invalid @enderror"
                    value="{{ old('email') }}"
                    placeholder="Masukkan email"
                >
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password</label>

                <input
                    type="password"
                    name="password"
                    id="password"
                    class="form-control @error('password') is-invalid @enderror"
                    placeholder="Masukkan password"
                >
            </div>

            <div class="form-check mb-4">
                <input
                    type="checkbox"
                    name="remember"
                    id="remember"
                    class="form-check-input"
                >
                <label for="remember" class="form-check-label">
                    Remember me
                </label>
            </div>

            <button type="submit" class="btn login-button w-100">
                <i class="bi bi-box-arrow-in-right me-2"></i>
                Sign In
            </button>
        </form>

        <hr>

        <p class="text-center text-muted small mb-0">
            &copy; {{ date('Y') }} Data Master
        </p>

    </div>
</div>

@endsection
