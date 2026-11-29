@extends('layouts.app')

@section('title', 'Detail Karyawan')

@section('content')
    <h2>Detail Karyawan</h2>

    <p>Nama: {{ $employee->firstname }} {{ $employee->lastname }}</p>
    <p>Email: {{ $employee->email }}</p>
    <p>Umur: {{ $employee->age }}</p>
    <p>Jabatan: {{ $employee->position->name ?? '-' }}</p>

    <a href="{{ route('employees.index') }}">Kembali</a>
@endsection
