@extends('layouts.app')

@section('title', 'Tambah Karyawan')

@section('content')

<style>
    .form-heading {
        margin-bottom: 25px;
    }

    .form-heading h2 {
        font-weight: 750;
        color: #172033;
    }

    .form-heading p {
        color: #64748b;
        margin-bottom: 0;
    }

    .employee-form-card {
        background: white;
        border-radius: 18px;
        overflow: hidden;
        border: 1px solid #e9edf5;
        box-shadow: 0 8px 30px rgba(15,23,42,.05);
        max-width: 850px;
    }

    .form-card-header {
        background: linear-gradient(135deg, #4f46e5, #2563eb);
        color: white;
        padding: 25px 30px;
    }

    .form-card-header h5 {
        font-weight: 700;
        margin-bottom: 5px;
    }

    .form-card-body {
        padding: 30px;
    }

    .form-label {
        font-weight: 650;
        color: #334155;
        font-size: 14px;
        margin-bottom: 8px;
    }

    .form-control, .form-select {
        padding: 12px 14px;
        border-radius: 10px;
        border: 1px solid #dbe2ea;
        font-size: 14px;
    }

    .form-control:focus, .form-select:focus {
        border-color: #4f46e5;
        box-shadow: 0 0 0 3px rgba(79,70,229,.10);
    }

    .form-actions {
        border-top: 1px solid #edf0f5;
        padding-top: 22px;
        margin-top: 25px;
        display: flex;
        justify-content: flex-end;
        gap: 10px;
    }

    .btn-save {
        background: #4f46e5;
        color: white;
        padding: 11px 22px;
        border-radius: 9px;
        border: none;
    }

    .btn-save:hover {
        background: #3730a3;
        color: white;
    }
</style>

<div class="form-heading">
    <h2>Tambah Karyawan</h2>
    <p>Masukkan informasi karyawan baru ke dalam sistem.</p>
</div>

<div class="employee-form-card">

    <div class="form-card-header">
        <h5>
            <i class="bi bi-person-plus-fill me-2"></i>
            Formulir Data Karyawan
        </h5>
        <small class="opacity-75">
            Lengkapi informasi berikut dengan benar.
        </small>
    </div>

    <div class="form-card-body">

        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Periksa kembali data yang dimasukkan.</strong>
                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('employees.store') }}"
              method="POST"
              enctype="multipart/form-data">
            @csrf

            <div class="row g-4">

                <div class="col-md-6">
                    <label class="form-label" for="firstname">
                        Nama Depan
                    </label>
                    <input type="text" name="firstname" id="firstname"
                        class="form-control" value="{{ old('firstname') }}"
                        placeholder="Masukkan nama depan" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label" for="lastname">
                        Nama Belakang
                    </label>
                    <input type="text" name="lastname" id="lastname"
                        class="form-control" value="{{ old('lastname') }}"
                        placeholder="Masukkan nama belakang">
                </div>

                <div class="col-md-6">
                    <label class="form-label" for="email">
                        Email
                    </label>
                    <input type="email" name="email" id="email"
                        class="form-control" value="{{ old('email') }}"
                        placeholder="contoh@email.com" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label" for="age">
                        Umur
                    </label>
                    <input type="number" name="age" id="age"
                        class="form-control" value="{{ old('age') }}"
                        placeholder="Masukkan umur" min="1" required>
                </div>

                <div class="col-12">
                    <label class="form-label" for="position_id">
                        Jabatan
                    </label>
                    <select name="position_id" id="position_id"
                        class="form-select" required>
                        <option value="">-- Pilih Jabatan --</option>
                        @foreach ($positions as $position)
                            <option value="{{ $position->id }}"
                                {{ old('position_id') == $position->id ? 'selected' : '' }}>
                                {{ $position->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Upload CV -->
                <div class="col-12">
                    <label class="form-label" for="cv">
                        Upload CV (PDF)
                    </label>
                    <input type="file" name="cv" id="cv"
                        class="form-control" accept=".pdf,application/pdf">
                    <small class="text-muted">
                        Format PDF, maksimal ukuran 2 MB. Boleh dikosongkan.
                    </small>
                </div>

            </div>

            <div class="form-actions">
                <a href="{{ route('employees.index') }}"
                   class="btn btn-light border px-4">
                    <i class="bi bi-arrow-left me-1"></i>
                    Kembali
                </a>

                <button type="submit" class="btn btn-save">
                    <i class="bi bi-check-circle me-1"></i>
                    Simpan Karyawan
                </button>
            </div>

        </form>
    </div>
</div>

@endsection
