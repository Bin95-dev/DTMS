@extends('layouts.master')

@section('content')
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Employee</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <!-- Font Awesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
    .container {
        max-width: 600px;
    }

    .card {
        border: none;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }

    .card-header {
        background-color: #007bff;
        color: #fff;
    }

    .card-header h2 {
        margin: 0;
    }

    .btn-primary {
        background-color: #007bff;
        border-color: #007bff;
    }

    .form-group label {
        font-weight: bold;
    }

    .alert-danger ul {
        margin-bottom: 0;
    }
    </style>
</head>

<body>

    <div class="container mt-5">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h2>Edit Employee</h2>
            </div>
            <div class="card-body">
                @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <form action="{{ route('employees.update', $employees->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="form-group">
                        <label for="firstname">Firstname:</label>
                        <input type="text" id="firstname" name="firstname" class="form-control"
                            value="{{ $employees->firstname }}" required>
                    </div>
                    <div class="form-group">
                        <label for="middlename">Middlename:</label>
                        <input type="text" id="middlename" name="middlename" class="form-control"
                            value="{{ $employees->middlename }}" required>
                    </div>
                    <div class="form-group">
                        <label for="lastname">Lastname:</label>
                        <input type="text" id="lastname" name="lastname" class="form-control"
                            value="{{ $employees->lastname }}" required>
                    </div>
                    <div class="form-group">
                        <label for="position">Position:</label>
                        <input type="text" id="position" name="position" class="form-control"
                            value="{{ $employees->position }}" required>
                    </div>
                    <button type="submit" class="btn btn-primary btn-block">Update Employee</button>
                </form>
            </div>
        </div>
    </div>
</body>

</html>

@endsection