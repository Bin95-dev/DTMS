@foreach($documents as $doc)
<tr>
    <td>{{ $loop->iteration }}</td>
    <td>{{ $doc->requisitioner }}</td>
    <td>{{ $doc->title }}</td>
    <td>{{ $doc->content }}</td>
    <td>{{ $doc->type }}</td>
    <td>{{ $doc->remarks }}</td>
    <td>{{ $doc->file_type }}</td> <!-- Display File Type -->
    
    <td>
        @if($doc->file_path)
            <a href="{{ asset('storage/' . $doc->file_path) }}" target="_blank" class="btn btn-sm btn-info">
                <i class="fas fa-file"></i> View File
            </a>
        @else
            <span class="text-muted">No file</span>
        @endif
    </td>
    <td class="d-flex">
        <!-- Action Dropdown -->
        <div class="dropdown">
            <button class="btn btn-secondary dropdown-toggle btn-sm" type="button" id="dropdownMenuButton{{ $doc->id }}"
                data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <span class="sr-only">Actions</span>
            </button>
            <div class="dropdown-menu dropdown-menu-right" aria-labelledby="dropdownMenuButton{{ $doc->id }}">
                <!-- Edit -->
                <a href="{{ route('documents.edit', $doc->id) }}" class="dropdown-item" title="Edit">
                    <i class="fas fa-edit"></i> Edit
                </a>
                
                <!-- Forward -->
                <button type="button" class="dropdown-item btn btn-success forward-btn" data-id="{{ $doc->id }}"
                    data-bs-toggle="modal" data-bs-target="#modal-forward" title="Forward">
                    <i class="fas fa-share"></i> Forward
                </button>

                <!-- Delete -->
                <form action="{{ route('documents.destroy', $doc->id) }}" method="POST" class="delete-form"
                    style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="button" class="dropdown-item text-danger delete-button" title="Delete">
                        <i class="fas fa-trash"></i> Delete
                    </button>
                </form>

                <!-- Print -->
                <button type="button" class="dropdown-item text-primary print-button" data-id="{{ $doc->id }}"
                    title="Print">
                    <i class="fas fa-print"></i> Print
                </button>
            </div>
        </div>
    </td>
</tr>
@endforeach


<!-- @foreach($documents as $doc)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $doc->requisitioner }}</td>
        <td>{{ $doc->title }}</td>
        <td>{{ $doc->content }}</td>
        <td>{{ $doc->type }}</td>
        <td>{{ $doc->remarks }}</td>
        <td class="d-flex"> -->
            <!-- Add the hidden arrow dropdown -->
            <!-- <div class="dropdown">
                <button class="btn btn-secondary dropdown-toggle btn-sm" type="button"
                    id="dropdownMenuButton{{ $doc->id }}" data-toggle="dropdown" aria-haspopup="true"
                    aria-expanded="false">
                    <span class="sr-only">Actions</span>
                </button>
                <div class="dropdown-menu dropdown-menu-right" aria-labelledby="dropdownMenuButton{{ $doc->id }}">
                    <a href="{{ route('documents.edit', $doc->id) }}" class="dropdown-item"
                        title="Edit">
                        <i class="fas fa-edit"></i> Edit
                    </a>
                    <button type="button" class="dropdown-item btn btn-success forward-btn" data-id="{{ $doc->id }}"
                        data-bs-toggle="modal" data-bs-target="#modal-forward" title="Forward">
                        <i class="fas fa-share"></i> Forward
                    </button> -->
                    <!-- <form action="{{ route('documents.forward', $doc->id) }}" method="POST" class="forward-form"
                    style="display:inline;">
                    @csrf
                    <button type="button" class="dropdown-item btn btn-success" data-id="{{ $doc->id }}" data-bs-toggle="modal" data-bs-target="#modal-forward" title="Forward">
                        <i class="fas fa-share"></i> Forward
                    </button>
                    </form> -->
                    <!-- <form action="{{ route('documents.destroy', $doc->id) }}" method="POST"
                        class="delete-form" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="dropdown-item text-danger delete-button" title="Delete">
                            <i class="fas fa-trash"></i> Delete
                        </button>
                    </form>
                    <button type="button" class="dropdown-item text-primary print-button" data-id="{{ $doc->id }}"
                        title="Print">
                        <i class="fas fa-print"></i> Print
                    </button>
                </div>
            </div> -->
            <!-- Modal PRINT -->
            <!-- <div class="modal fade" id="printModal" tabindex="-1" role="dialog" aria-labelledby="printModalLabel"
            aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="printModalLabel">Print Barcode</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body"> -->
            <!-- Barcode iframe will be injected here by JavaScript -->
            <!-- </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div> -->
        <!-- </td>
    </tr> -->
<!-- @endforeach -->
