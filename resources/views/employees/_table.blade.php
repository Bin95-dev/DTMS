@foreach($employees as $employee)
<tr>
    <!-- <td>{{ $loop->iteration }}</td> -->
    <td>{{ $employee->firstname }}</td>
    <td>{{ $employee->middlename }}</td>
    <td>{{ $employee->lastname }}</td>
    <td>{{ $employee->position }}</td>
    <td>{{ $employee->created_at->format('Y-m-d H:i:s') }}</td>
    <td class="d-flex">
        <a href="{{ route('employees.edit', $employee->id) }}" class="btn btn-success btn-sm mr-2" title="Edit">
            <i class="fas fa-wrench"></i>
        </a>
        <form action="{{ route('employees.destroy', $employee->id) }}" method="POST" class="delete-form"
            style="display:inline">
            @csrf
            @method('DELETE')
            <button type="button" class="btn btn-danger btn-sm delete-button" title="Delete">
                <i class="fas fa-times"></i>
            </button>
        </form>
    </td>
</tr>
@endforeach