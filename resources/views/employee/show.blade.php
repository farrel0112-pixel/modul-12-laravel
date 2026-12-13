@extends('layouts.app')

@section('title', 'Detail Karyawan')

@section('content')
    <h2>Detail Karyawan</h2>

    <p>Nama: {{ $employee->firstname }} {{ $employee->lastname }}</p>
    <p>Email: {{ $employee->email }}</p>
    <p>Umur: {{ $employee->age }}</p>
    <p>Jabatan: {{ $employee->position->name ?? '-' }}</p>

    <hr>

    <h3>Dokumen CV</h3>

    @if ($employee->encrypted_filename)
        <p>Nama File: {{ $employee->original_filename }}</p>

        <a href="{{ route('employees.download-cv', $employee->id) }}">
            Download CV
        </a>
    @else
        <p>Belum ada CV yang diunggah.</p>
    @endif

    <br><br>
    <a href="{{ route('employees.index') }}">Kembali</a>
@endsection
