<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Faculty</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css_style/faculty.css') }}">
    <style>
        .error-message {
            color: #d93025; /* soft red */
            font-size: 0.85rem;
            margin-top: 4px;
            margin-left: 52px;
            margin-right: 65px;
            padding: 6px 10px;
            background-color: #fdecea;
            border-left: 4px solid #d93025;
            border-radius: 4px;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
    </style>
</head>
<body>
   @if(session()->has('success'))
        <div style="color: green; font-size: 1.2rem; text-align: center; margin-top: 20px;">
            {{ session()->get('success') }}
        </div>
    @endif
    <div class="container">
        <h2>Faculty Dashboard</h2>
        <form action="{{ route('save.data')}}" method="POST">
            @csrf
            <div>
                <label for="name">Faculty Name:</label>
                <input type="text" id="name" name="f_name" placeholder="Enter Faculty Name" value="{{ old('f_name') }}">
                @error('f_name')
                    <p class="error-message">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label>Your Gender:</label>
                <div class="form-inline">
                    <label for="male"><input type="radio" id="male" name="f_gender" value="male" {{ old('f_gender') == 'male' ? 'checked' : '' }}> Male</label>
                    <label for="female"><input type="radio" id="female" name="f_gender" value="female" {{ old('f_gender') == 'female' ? 'checked' : ''}}> Female</label>
                    @error('f_gender')
                        <p class="error-message">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label for="email">Faculty Email:</label>
                <input type="email" id="email" name="f_email" placeholder="Enter Faculty Email" value="{{ old('f_email') }}">
                @error('f_email')
                    <p class="error-message">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password">Enter Your Password:</label>
                <input type="password" id="password" name="password" placeholder="Enter Your Password" >
                @error('password')
                    <p class="error-message">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="confirm_password">Confirm Your Password:</label>
                <input type="password" id="confirm_password" name="confirm_password" placeholder="Confirm Your Password">
                @error('confirm_password')
                    <p class="error-message">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="number">Contact Number:</label>
                <input type="text" id="number" name="contact_number" placeholder="Enter Contact Number" value="{{ old('contact_number') }}">
                @error('contact_number')
                    <p class="error-message">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label>Assign:</label>
                <div class="form-inline">
                    <label><input type="checkbox" name="courses[]" value="Mathematics" {{ in_array('Mathematics',old('courses',[])) ? 'checked' : ''}}> Mathematics</label>
                    <label><input type="checkbox" name="courses[]" value="Physics" {{ in_array('Physics',old('courses',[])) ? 'checked' : ''}}> Physics</label>
                    <label><input type="checkbox" name="courses[]" value="Chemistry" {{ in_array('Chemistry',old('courses',[])) ? 'checked' : ''}}> Chemistry</label>
                    <label><input type="checkbox" name="courses[]" value="Biology" {{ in_array('Biology',old('courses',[])) ? 'checked' : ''}}> Biology</label>
                    @error('courses')
                        <p class="error-message">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label for="level">Teaching Level:</label>
                <select name="f_level" id="level">
                    <option value="undergraduate" {{ old('f_level') == 'undergraduate' ? 'selected' : ''}}>Undergraduate</option>
                    <option value="postgraduate" {{ old('f_level') == 'postgraduate' ? 'selected' : ''}}>Postgraduate</option>
                    <option value="phd" {{ old('f_level') == 'phd' ? 'selected' : ''}}>PhD</option>
                </select>
                @error('f_level')
                    <p class="error-message">{{ $message }}</p>
                @enderror
            </div>

            <div class="button-group">
                <input type="submit" value="Submit">
                <input type="reset" value="Reset">
            </div>
        </form>
    </div>
    <div>
        <table class="faculty-table">
            <thead>
                <th>ID</th>
                <th>Faculty Name</th>
                <th>Gender</th>
                <th>Email</th>
                {{-- <th>Password</th> --}}
                <th>Contact Number</th>
                <th>Courses</th>
                <th>Level</th>
                <th>Delete</th>
                <th>Update</th>
            </thead>
            @foreach ($facultyData as $single_column)
            <tbody>
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $single_column->f_name }}</td>
                    <td>{{ $single_column->f_gender }}</td>
                    <td>{{ $single_column->f_email }}</td>
                    {{-- <td>{{ $single_column->password }}</td> --}}
                    <td>{{ $single_column->contact_number }}</td>
                    <td>{{ $single_column->courses }}</td>
                    <td>{{ $single_column->f_level }}</td>
                    <td><a href="{{ route('delete.data',$single_column->id) }}">delete</a></td>
                    <td><a href="{{ route('edit.data',$single_column->id)}}">update</a></td>
                </tr>
            </tbody>
            @endforeach
        </table>
        <div>
            {{ $facultyData->links('pagination::bootstrap-5') }}
    </div>
</body>
</html>

