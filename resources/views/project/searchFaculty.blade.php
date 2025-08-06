<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Show Faculty Data</title>
    
    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <h2 class="mb-4 text-center">Faculty Records</h2>
        <form method="GET" action="{{ url('/faculty/search') }}" class="mb-3">
            <input type="text" name="search" value="{{ $search }}" placeholder="Search by name" class="form-control w-50 d-inline-block">
            <button type="submit" class="btn btn-primary ms-2">Search</button>
            @if(request('search'))
                <a href="{{ route('search.data') }}" class="btn btn-secondary ms-2">Reset</a>
            @endif
        </form>

        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle shadow-sm">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Faculty Name</th>
                        <th>Gender</th>
                        <th>Email</th>
                        <th>Contact Number</th>
                        <th>Courses</th>
                        <th>Level</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($facultyData as $single_column_data)
                        <tr @if($search && stripos($single_column_data->f_name, $search) !== false) class="table-success"  @endif>
                            <td>{{ $single_column_data->id }}</td>
                            <td>{{ $single_column_data->f_name }}</td>
                            <td>{{ $single_column_data->f_gender }}</td>
                            <td>{{ $single_column_data->f_email }}</td>
                            <td>{{ $single_column_data->contact_number }}</td>
                            <td>{{ $single_column_data->courses }}</td>
                            <td>{{ $single_column_data->f_level }}</td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-danger">No records found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div>
            {{ $facultyData->links('pagination::bootstrap-5') }}
        </div>
    </div>

  
</body>
</html>
