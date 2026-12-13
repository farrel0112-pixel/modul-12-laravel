@extends('layouts.app')

@section('title', 'Edit Karyawan')

@section('content')
    <h2>Edit Karyawan</h2>

    <form action="{{ route('employees.update', $employee->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <p>Nama Depan</p>
        <input type="text" name="firstname" value="{{ $employee->firstname }}" required>

        <p>Nama Belakang</p>
        <input type="text" name="lastname" value="{{ $employee->lastname }}">

        <p>Email</p>
        <input type="email" name="email" value="{{ $employee->email }}" required>

        <p>Umur</p>
        <input type="number" name="age" value="{{ $employee->age }}" required>

        <p>Jabatan</p>
        <select name="position_id" required>
            @foreach ($positions as $position)
                <option value="{{ $position->id }}"
                    {{ $employee->position_id == $position->id ? 'selected' : '' }}>
                    {{ $position->name }}
                </option>
            @endforeach
        </select>

        <p>Upload CV Baru (PDF)</p>
        <input type="file" name="cv" accept=".pdf,application/pdf">

        @if ($employee->original_filename)
            <p>CV Saat Ini: {{ $employee->original_filename }}</p>
            <small>Kosongkan jika tidak ingin mengganti CV.</small>
        @endif

        <br><br>
        <button type="submit">Update</button>
        <a href="{{ route('employees.index') }}">Kembali</a>
    </form>
@endsection
