@extends('layouts.app')

@section('title', 'My Profile')

@section('content')

<style>
    .profile-heading h2 {
        font-weight: 750;
        color: #172033;
    }

    .profile-heading p {
        color: #64748b;
    }

    .profile-card {
        max-width: 750px;
        background: white;
        border-radius: 18px;
        overflow: hidden;
        border: 1px solid #e9edf5;
        box-shadow: 0 8px 30px rgba(15,23,42,.05);
    }

    .profile-header {
        padding: 30px;
        background: linear-gradient(135deg, #4f46e5, #2563eb);
        color: white;
    }

    .profile-avatar {
        width: 75px;
        height: 75px;
        background: rgba(255,255,255,.2);
        border-radius: 22px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 35px;
        margin-bottom: 15px;
    }

    .profile-body {
        padding: 30px;
    }

    .form-label {
        font-weight: 650;
        color: #334155;
        font-size: 14px;
    }

    .form-control {
        padding: 12px;
        border-radius: 10px;
    }
</style>

<div class="profile-heading mb-4">
    <h2>My Profile</h2>
    <p>Kelola informasi akun administrator kamu.</p>
</div>

<div class="profile-card">

    <div class="profile-header">
        <div class="profile-avatar">
            <i class="bi bi-person-fill"></i>
        </div>

        <h4 class="fw-bold mb-1">{{ $user->name }}</h4>
        <p class="mb-0 opacity-75">{{ $user->email }}</p>
    </div>

    <div class="profile-body">

        @if (session('success'))
            <div class="alert alert-success">
                <i class="bi bi-check-circle-fill me-2"></i>
                {{ session('success') }}
            </div>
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

        <h5 class="fw-bold mb-4">Informasi Akun</h5>

        <form action="{{ route('profile.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label for="name" class="form-label">Nama Lengkap</label>

                <input
                    type="text"
                    name="name"
                    id="name"
                    class="form-control"
                    value="{{ old('name', $user->name) }}"
                    required
                >
            </div>

            <div class="mb-4">
                <label for="email" class="form-label">Alamat Email</label>

                <input
                    type="email"
                    name="email"
                    id="email"
                    class="form-control"
                    value="{{ old('email', $user->email) }}"
                    required
                >
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('employees.index') }}"
                   class="btn btn-light border px-4">
                    Kembali
                </a>

                <button type="submit" class="btn btn-primary px-4">
                    <i class="bi bi-save me-1"></i>
                    Simpan Perubahan
                </button>
            </div>

        </form>

    </div>
</div>

@endsection
