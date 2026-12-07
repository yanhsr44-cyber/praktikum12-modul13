
<div class="d-flex gap-1">
    <a href="{{ route('employees.show', $employee->id) }}"
       class="btn btn-info btn-sm text-white">
        <i class="bi bi-eye"></i> Detail
    </a>

    <a href="{{ route('employees.edit', $employee->id) }}"
       class="btn btn-warning btn-sm">
        <i class="bi bi-pencil"></i> Edit
    </a>

    <form action="{{ route('employees.destroy', $employee->id) }}"
          method="POST"
          onsubmit="return confirm('Yakin ingin menghapus data employee ini?')">
        @csrf
        @method('DELETE')

        <button type="submit" class="btn btn-danger btn-sm">
            <i class="bi bi-trash"></i> Delete
        </button>
    </form>
</div>
