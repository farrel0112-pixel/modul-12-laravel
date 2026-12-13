@extends('layouts.app')

@section('title', 'Daftar Karyawan')

@section('content')

<style>
    .dashboard-heading { margin-bottom: 28px; }
    .dashboard-heading h2 {
        font-weight: 750;
        color: #172033;
        margin-bottom: 7px;
    }
    .dashboard-heading p { color: #64748b; margin: 0; }

    .employee-summary {
        background: linear-gradient(135deg, #4f46e5, #2563eb);
        color: white;
        padding: 24px;
        border-radius: 16px;
        margin-bottom: 25px;
        box-shadow: 0 8px 25px rgba(79,70,229,.16);
    }

    .summary-label { font-size: 14px; opacity: .85; }
    .summary-number {
        font-size: 32px;
        font-weight: 750;
        margin-top: 5px;
    }

    .employee-card {
        background: white;
        border-radius: 16px;
        border: 1px solid #e9edf5;
        overflow: hidden;
        box-shadow: 0 5px 25px rgba(15,23,42,.04);
    }

    .employee-card-header {
        padding: 22px 25px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        border-bottom: 1px solid #edf0f5;
    }

    .employee-card-header h5 {
        font-weight: 700;
        margin: 0;
        color: #172033;
    }

    .employee-table { margin: 0; vertical-align: middle; }

    .employee-table thead th {
        background: #f8fafc;
        color: #64748b;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: .5px;
        padding: 16px;
        white-space: nowrap;
    }

    .employee-table tbody td {
        padding: 16px;
        color: #475569;
        font-size: 14px;
        vertical-align: middle;
    }

    .employee-name { color: #172033; font-weight: 650; }

    .employee-avatar {
        width: 36px;
        height: 36px;
        border-radius: 11px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #eef2ff;
        color: #4f46e5;
        margin-right: 9px;
    }

    .position-badge {
        background: #eef2ff;
        color: #4f46e5;
        padding: 6px 11px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 650;
    }

    .action-buttons { display: flex; gap: 6px; }
    .action-buttons .btn { font-size: 12px; padding: 6px 10px; }

    .dataTables_wrapper { padding: 20px; }
    .dataTables_wrapper .row { align-items: center; }
    .dataTables_wrapper .dataTables_filter input {
        border: 1px solid #dee2e6;
        border-radius: 7px;
        padding: 6px 10px;
        margin-left: 6px;
    }
    .dataTables_wrapper .dataTables_length select {
        border: 1px solid #dee2e6;
        border-radius: 7px;
        padding: 5px 25px 5px 8px;
    }

    @media (max-width: 576px) {
        .employee-card-header {
            align-items: flex-start;
            flex-direction: column;
        }
    }
</style>

<div class="dashboard-heading">
    <h2>Dashboard Karyawan</h2>
    <p>Kelola dan pantau seluruh data karyawan perusahaan.</p>
</div>

<div class="employee-summary">
    <div class="summary-label">
        <i class="bi bi-people-fill me-2"></i>
        Total Karyawan Terdaftar
    </div>
    <div class="summary-number" id="totalEmployees">Memuat...</div>
    <div class="small mt-1 opacity-75">
        Data karyawan dalam sistem Data Master
    </div>
</div>

<div class="employee-card">
    <div class="employee-card-header">
        <div>
            <h5>Daftar Karyawan</h5>
            <small class="text-muted">Informasi seluruh karyawan</small>
        </div>

        <a href="{{ route('employees.create') }}" class="btn btn-primary">
            <i class="bi bi-person-plus-fill me-1"></i>
            Tambah Karyawan
        </a>
    </div>

    <div class="table-responsive">
        <table id="employeesTable"
               class="table table-bordered table-hover table-striped employee-table w-100">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>No.</th>
                    <th>Nama Karyawan</th>
                    <th>Email</th>
                    <th>Umur</th>
                    <th>Jabatan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
        </table>
    </div>
</div>

@endsection

@push('scripts')
<script type="module">
document.addEventListener('DOMContentLoaded', function () {
    const table = document.querySelector('#employeesTable');

    const employeeTable = new DataTable(table, {
        processing: true,
        serverSide: true,
        ajax: '{{ route("employees.getData") }}',
        columns: [
            { data: 'id', name: 'id', visible: false },
            {
                data: 'DT_RowIndex',
                name: 'DT_RowIndex',
                orderable: false,
                searchable: false
            },
            {
                data: null,
                name: 'firstname',
                render: function (data, type, row) {
                    return `<span class="employee-avatar">
                        <i class="bi bi-person-fill"></i>
                    </span>
                    <span class="employee-name">
                        ${row.firstname ?? ''} ${row.lastname ?? ''}
                    </span>`;
                }
            },
            { data: 'email', name: 'email' },
            {
                data: 'age',
                name: 'age',
                render: function (data) {
                    return data + ' tahun';
                }
            },
            {
                data: 'position.name',
                name: 'position.name',
                defaultContent: '-',
                render: function (data) {
                    return `<span class="position-badge">${data ?? '-'}</span>`;
                }
            },
            {
                data: 'actions',
                name: 'actions',
                orderable: false,
                searchable: false
            }
        ],
        order: [[0, 'desc']],
        pageLength: 10,
        lengthMenu: [10, 25, 50, 100],
        language: {
            processing: 'Memproses...',
            search: 'Cari:',
            lengthMenu: 'Tampilkan _MENU_ data',
            info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ data',
            infoEmpty: 'Tidak ada data',
            zeroRecords: 'Data tidak ditemukan',
            paginate: {
                first: 'Pertama',
                last: 'Terakhir',
                next: 'Berikutnya',
                previous: 'Sebelumnya'
            }
        }
    });

    employeeTable.on('xhr', function (e, settings, json) {
        if (json) {
            document.querySelector('#totalEmployees').textContent =
                json.recordsTotal;
        }
    });
});
</script>
@endpush
