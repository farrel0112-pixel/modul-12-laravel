@extends('layouts.app')

@section('title', 'Tambah Karyawan')

@section('content')
    <h2>Tambah Karyawan</h2>

    <form action="{{ route('employees.store') }}" method="POST">
        @csrf

        <p>Nama Depan</p>
        <input type="text" name="firstname" required>

        <p>Nama Belakang</p>
        <input type="text" name="lastname">

        <p>Email</p>
        <input type="email" name="email" required>

        <p>Umur</p>
        <input type="number" name="age" required>

        <p>Jabatan</p>
        <select name="position_id" required>
            @foreach ($positions as $position)
                <option value="{{ $position->id }}">
                    {{ $position->name }}
                </option>
            @endforeach
        </select>

        <br><br>
        <button type="submit">Simpan</button>
        <a href="{{ route('employees.index') }}">Kembali</a>
    </form>
@endsection
