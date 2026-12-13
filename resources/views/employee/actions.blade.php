<div class="action-buttons d-flex gap-2">

    <a href="{{ route('employees.show', $employee->id) }}"
       class="btn btn-info btn-sm text-white">
        Detail
    </a>

    <a href="{{ route('employees.edit', $employee->id) }}"
       class="btn btn-warning btn-sm">
        Edit
    </a>

    <form action="{{ route('employees.destroy', $employee->id) }}"
          method="POST"
          data-confirm-delete
          data-confirm-title="Delete {{ $employee->firstname . ' ' . $employee->lastname }}?">

        @csrf
        @method('DELETE')

        <button type="submit" class="btn btn-danger btn-sm">
            Hapus
        </button>
    </form>

</div>
