@extends('layouts.app')

@section('title', 'Daftar Karyawan')

@section('content')
    <h2>Daftar Karyawan</h2>

    <a href="{{ route('employees.create') }}">+ Tambah Karyawan</a>

    <br><br>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Umur</th>
                <th>Jabatan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($employees as $employee)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $employee->firstname }} {{ $employee->lastname }}</td>
                    <td>{{ $employee->email }}</td>
                    <td>{{ $employee->age }}</td>
                    <td>{{ $employee->position->name ?? '-' }}</td>
                    <td>
                        <a href="{{ route('employees.show', $employee->id) }}">Detail</a> |
                        <a href="{{ route('employees.edit', $employee->id) }}">Edit</a>

                        <form action="{{ route('employees.destroy', $employee->id) }}"
                              method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                onclick="return confirm('Yakin ingin menghapus?')">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
