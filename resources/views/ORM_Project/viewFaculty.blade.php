<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Faculty Records</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f8f9fa;
        }

        .container {
            margin-top: 40px;
        }

        .table thead {
            background-color: #343a40;
            color: white;
        }

        .action-links a {
            text-decoration: none;
        }

        .btn-update {
            background-color: #0d6efd;
            color: white;
        }

        .btn-delete {
            background-color: #dc3545;
            color: white;
        }
        .btn btn-primary mb-3 {
            background-color: #007bff;
            color: white;
            width:200px;
            margin-left: 60px;

        }
    </style>
</head>
<body>

    <div class="container">
        <div class="text-center mb-4">
            <h2 class="fw-bold text-dark">Faculty Records</h2>
        </div>
        <div>
            <a href="{{ route('view.faculty') }}" class="btn btn-primary mb-3">Add Faculty</a>
        </div>
        @if (session()->has('success'))
            <div class="alert alert-success">{{ session()->get('success') }}</div>
        @endif
        <div class="card shadow-sm">
            <div class="card-body">
                <table class="table table-bordered table-striped align-middle text-center">
                    <thead>
                        <tr>
                            <th>S.No</th>
                            <th>Faculty Name</th>
                            <th>Faculty Gender</th>
                            <th>Faculty Email</th>
                            <th>Contact Number</th>
                            <th>Assign Courses</th>
                            <th>Edu Level</th>
                            <th colspan="2">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($faculty_data_show as $faculty)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $faculty->faculty_name }}</td>
                                <td>{{ $faculty->faculty_gender }}</td>
                                <td>{{ $faculty->faculty_email }}</td>
                                <td>{{ $faculty->faculty_contact_number }}</td>
                                <td>{{ $faculty->assign_courses }}</td>
                                <td>{{ $faculty->faculty_level }}</td>
                                <td class="action-links">
                                    <a href="{{ route('delete.faculty',$faculty->id) }}" class="btn btn-sm btn-delete" onclick="return confirm('Are you sure you want to delete this record?');">Delete</a>
                                </td>
                                <td class="action-links">
                                    <a href="{{ route('edit.faculty',$faculty->id) }}" class="btn btn-sm btn-update">Update</a>
                                </td>   
                            </tr>
                        @endforeach
                        @if($faculty_data_show->isEmpty())
                            <tr>
                                <td colspan="9" class="text-center text-muted">No Faculty Records is found.</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
        <div class="d-flex justify-content-end mt-3">
            <a href="{{ route('main.page')}}" class="btn btn-primary">Back to Main Page</a>
        </div>
    </div>
</body>
</html>
