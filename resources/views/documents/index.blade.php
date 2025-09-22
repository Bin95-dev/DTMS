@extends('layouts.master')
@section('content')
@php
$messageType = session('message_type', ''); // Possible values: 'created', 'updated', 'deleted'
$message = session('success', '');
@endphp

<!-- Page Title and Include Stylesheets -->
<!-- <title>Employee List</title> -->
<link rel="stylesheet" href="{{ asset('public/admin/plugins/toastr/toastr.min.css') }}">
<link rel="stylesheet" href="{{ asset('public/admin/plugins/sweetalert2-theme-bootstrap-4/bootstrap-4.min.css') }}">
<link rel="stylesheet" href="{{ asset('public/admin/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet"
    href="{{ asset('public/admin/plugins/datatables-responsive/css/responsive.bootstrap4.min.css') }}">
<link rel="stylesheet" href="{{ asset('public/admin/plugins/datatables-buttons/css/buttons.bootstrap4.min.css') }}">
<link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
<!-- Bootstrap CSS -->
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

<!-- Inline Styles -->
<style>
.search-input {
    width: 200px;
    padding: 0.375rem 0.75rem;
    border: 1px solid #ced4da;
    border-radius: 0.25rem;
}

.pagination-wrapper {
    margin-top: 20px;
    margin-bottom: 20px;
    display: flex;
    justify-content: center;
}

.pagination {
    display: inline-flex;
    list-style: none;
    padding: 0;
    border-radius: 4px;
}

.pagination li {
    margin: 0 5px;
}

.pagination a,
.pagination span {
    color: #007bff;
    background-color: #fff;
    border: 1px solid #dee2e6;
    padding: 8px 12px;
    text-decoration: none;
    border-radius: 4px;
    transition: background-color 0.2s, color 0.2s;
}

.pagination a:hover,
.pagination a:focus {
    background-color: #e9ecef;
    color: #0056b3;
}

.pagination .active span {
    color: #fff;
    background-color: #007bff;
    border-color: #007bff;
}

.form-label {
    display: inline-block;
    vertical-align: middle;
    margin-right: 5px;

}

.custom-table {
    border-collapse: collapse;
    width: 100%;
    /* Full width of the container */
    background-color: #f8f9fa;
    /* Light background color */
    margin: 0 auto;
    /* Center the table horizontally */
    max-width: 1200px;
    /* Set a maximum width for the table */
}

.custom-table thead th {
    background-color: #343a40;
    /* Dark header background */
    color: #ffffff;
    /* White text color for header */
    text-align: left;
    font-weight: bold;
    border-bottom: 2px solid #dee2e6;
    /* Light border for separation */
}

.custom-table tbody tr {
    transition: background-color 0.3s ease;
}

.custom-table tbody tr:hover {
    background-color: #e9ecef;
    /* Slightly darker background on hover */
}

.custom-table td,
.custom-table th {
    padding: 12px 15px;
    border: 1px solid #dee2e6;
    /* Light border color */
}

.entries-info,
.pagination-wrapper {
    margin-top: 20px;


}


/* .form-select { display: inline-block; vertical-align: middle; }
    .form-group { display: flex; align-items: center; }
    .form-label-wrapper { display: flex; justify-content: flex-start; width: 100%; } */
</style>

<div class="container mt-5">
    <!-- Header with Add New Button -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="font-weight-bold">Document List</h2>
        <!-- <a href="#" class="btn btn-success" data-toggle="modal" data-target="#modal-doc" style="color:white">
            <i class="fas fa-plus"></i> {{ __('Add New') }}
        </a> -->
    </div>

    <!-- Per Page Dropdown -->
    <div class="d-flex justify-content-between align-items-center mb-3">

        <!-- <div class="d-flex justify-content-between align-items-center mb-3"> -->
        <form id="perPageForm" class="d-flex align-items-center">
            <label for="perPage" class="mb-0 mr-2" style="font-weight: normal;">Show</label>
            <!-- <div class="form-label">
                <span for="perPage" class="col-form-label">Show</span>
            </div> -->
            <!-- <select name="per_page" id="perPage"
                class="form-control form-control-sm d-inline-block w-auto mr-2 form-select"
                onchange="loadData(this.value)"> -->
            <select name="per_page" id="perPage" class="form-select form-select-sm w-auto mr-2"
                onchange="loadData(this.value)">
                <!-- <option value="5" {{ $perPage == 5 ? 'selected' : '' }}>5</option> -->
                <option value="10" {{ $perPage == 10 ? 'selected' : '' }}>
                    10</option>
                <option value="25" {{ $perPage == 25 ? 'selected' : '' }}>
                    25</option>
                <option value="50" {{ $perPage == 50 ? 'selected' : '' }}>
                    50</option>
            </select>
            <!-- <label class="col-form-label">entries</label> -->
            <span class="entries-text">entries</span>
        </form>

        <div class="search-container">
            <input type="text" id="searchInput" class="search-input" placeholder="Search Documents..." />
        </div>
    </div>

    <!-- Success Message -->
    @if(session('success'))
    <!-- Display success message -->
    @endif

    <!-- Documents Table -->
    <div class="table-responsive">
        <table class="custom-table table" id="docTbl">
            <thead>
                <tr>
                    <th>RECNO.</th>
                    <th>REQUISITIONER</th>
                    <th>TITLE</th>
                    <th>CONTENT</th>
                    <th>TYPE</th>
                    <th>REMARKS</th>
                    <th>FILE TYPE</th> <!-- New Column -->
                    <th>FILE</th><!-- New Column -->
                    <th>ACTION</th>
                </tr>
            </thead>
            <tbody id="table-body">
                @if($documents->isEmpty())
                <tr>
                    <td colspan="10" class="text-center">No Records Found!</td>
                </tr>
                @else
                @include('documents._table', ['documents' => $documents])
                @endif
            </tbody>
        </table>

        <!-- Pagination Links -->
        <div class="d-flex justify-content-between align-items-center">
            <span class="mb-0 text-muted flex-grow-1">
                Showing {{ $start }} to {{ $end }} of {{ $totalEntries }} entries
            </span>
            <nav aria-label="Page navigation">
                <ul class="pagination mb-0" id="pagination-links">
                    @include('documents._pagination', ['documents' => $documents, 'perPage' => $perPage])
                </ul>
            </nav>
        </div>

    </div>


    <!-- Modal -->
    @include('documents.forward')

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.js"></script>
    <script src="{{ asset('public/admin/plugins/datatables-buttons/js/buttons.html5.min.js') }}">
    </script>
    <script src="{{ asset('public/admin/plugins/datatables-buttons/js/buttons.print.min.js') }}">
    </script>
    <script src="{{ asset('public/admin/plugins/datatables-buttons/js/buttons.colVis.min.js') }}">
    </script>
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>


    <!-- Custom Scripts -->
    <script>
    $(document).ready(function() {
        // Display success message with SweetAlert2
        var messageType = '{{ $messageType }}';
        var message = '{{ $message }}';

        if (message) {
            var title = getSuccessTitle(messageType);
            showToastNotification(title, message);
        }

        // Initialize search functionality
        initSearchFunctionality();

        // Initialize delete confirmation with SweetAlert2
        initDeleteConfirmation();

        // Initial load of data
        loadData(1);

        // Handle changes in the number of entries per page
        $('#perPage').on('change', function() {
            loadData(1); // Reload the first page when per-page value changes
        });

        // Event listener for pagination links
        $(document).on('click', '.pagination a', function(e) {
            e.preventDefault();
            var url = $(this).attr('href');
            var page = new URL(url).searchParams.get('page');
            loadData(page);
        });
    });

    // Function to initialize delete confirmation
    function initDeleteConfirmation() {
        $(document).on('click', '.delete-button', function(e) {
            e.preventDefault();
            var form = $(this).closest('form');
            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    }

    // Function to get success title based on messageType
    function getSuccessTitle(messageType) {
        switch (messageType) {
            case 'created':
                return 'Record Created';
            case 'updated':
                return 'Record Updated';
            case 'deleted':
                return 'Record Deleted';
            default:
                return 'Success';
        }
    }

    // Function to show toast notification with SweetAlert2
    function showToastNotification(title, message) {
        Swal.fire({
            icon: 'success',
            title: title,
            text: message,
            timer: 3000,
            showConfirmButton: false,
            position: 'top-end',
            toast: true
        });
    }

    // Function to initialize search functionality
    function initSearchFunctionality() {
        $('#searchInput').on('keyup', function() {
            var value = $(this).val().toLowerCase();
            $('#docTbl tbody tr').filter(function() {
                $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
            });
        });
    }

    // Function to load data via AJAX
    function loadData(page) {
        var perPage = $('#perPage').val();

        $.ajax({
            url: "{{ url('/documents') }}",
            type: 'get',
            data: {
                page: page,
                per_page: perPage // Include the per_page parameter
            },
            // beforeSend: function() {
            //     // Optionally show a loading indicator
            // },
            success: function(response) {
                $('#table-body').html(response.data); // Load data into table body
                $('#pagination-links').html(response.pagination); // Load pagination links
                updateEntriesInfo(response.start, response.end, response
                    .totalEntries); // Update entries info
            },
            error: function(xhr) {
                // Handle errors if necessary
                console.log(xhr.responseText);
            }
        });
    }

    // Function to update entries info
    function updateEntriesInfo(start, end, totalEntries) {
        $('.entries-info .col-form-label').text(
            `Showing ${start} to ${end} of ${totalEntries} entries`
        );
    }

    $(document).ready(function() {
        $('.forward-btn').click(function() {
            let documentId = $(this).data('id');

            $.ajax({
                url: '/get-data/' + documentId, // Adjust this URL to match your route
                type: 'GET',
                dataType: 'json',
                success: function(response) {
                    if (response) {
                        $('#document-id').val(response.id);
                        $('#type').val(response.type);
                        $('#remarks').val(response.remarks);
                        $('#concerned_unit').val(response.concerned_unit);
                    }
                },
                error: function(xhr, status, error) {
                    console.error("Error fetching data:", error);
                }
            });
        });
    });

    // Handle Print Button Click
    document.querySelectorAll(".print-button").forEach(button => {
        button.addEventListener("click", function() {
            let docId = this.getAttribute("data-id");
            let printUrl = `/documents/print/${docId}`; // Adjust route if needed
            window.open(printUrl, '_blank');
        });
    });
    </script>
</div>
@endsection