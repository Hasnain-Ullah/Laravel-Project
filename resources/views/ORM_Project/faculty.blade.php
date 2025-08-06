<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Faculty</title>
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
    <div class="container">
        <h2>Faculty Dashboard</h2>
        <form action="{{ route('insert.faculty') }}" method="POST">
            @csrf
            <div>
                <label for="name">Faculty Name:</label>
                <input type="text" id="name" name="faculty_name" placeholder="Enter Faculty Name" value="{{ old('faculty_name') }}">
                @error('faculty_name')
                    <p class="error-message">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label>Your Gender:</label>
                <div class="form-inline">
                    <label for="male"><input type="radio" id="male" name="faculty_gender" value="male" {{ old('faculty_gender') == 'male' ? 'checked' : '' }}> Male</label>
                    <label for="female"><input type="radio" id="female" name="faculty_gender" value="female" {{ old('faculty_gender') == 'female' ? 'checked' : ''}}> Female</label>
                    @error('faculty_gender')
                        <p class="error-message">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label for="department">Department:</label>
                <select name="faculty_department" id="department">
                    <option value="">Select Department</option>
                    @foreach($departments as $department)
                        <option value="{{ $department->id }}" {{ old('faculty_department') == $department->id ? 'selected' : '' }}>{{ $department->department_name }}</option>
                    @endforeach
                </select>
                @error('faculty_department')
                    <p class="error-message">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="email">Faculty Email:</label>
                <input type="email" id="email" name="faculty_email" placeholder="Enter Faculty Email" value="{{ old('faculty_email') }}">
                @error('faculty_email')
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
                <input type="text" id="number" name="faculty_contact_number" placeholder="Enter Contact Number" value="{{ old('faculty_contact_number') }}">
                @error('faculty_contact_number')
                    <p class="error-message">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label>Assign:</label>
                <div class="form-inline">
                    <label><input type="checkbox" name="assign_courses[]" value="Mathematics" {{ in_array('Mathematics',old('assign_courses',[])) ? 'checked' : ''}}> Mathematics</label>
                    <label><input type="checkbox" name="assign_courses[]" value="Physics" {{ in_array('Physics',old('assign_courses',[])) ? 'checked' : ''}}> Physics</label>
                    <label><input type="checkbox" name="assign_courses[]" value="Chemistry" {{ in_array('Chemistry',old('assign_courses',[])) ? 'checked' : ''}}> Chemistry</label>
                    <label><input type="checkbox" name="assign_courses[]" value="Biology" {{ in_array('Biology',old('assign_courses',[])) ? 'checked' : ''}}> Biology</label>
                    @error('assign_courses')
                        <p class="error-message">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label for="level">Teaching Level:</label>
                <select name="faculty_level" id="level">
                    <option value="undergraduate" {{ old('faculty_level') == 'undergraduate' ? 'selected' : ''}}>Undergraduate</option>
                    <option value="postgraduate" {{ old('faculty_level') == 'postgraduate' ? 'selected' : ''}}>Postgraduate</option>
                    <option value="phd" {{ old('faculty_level') == 'phd' ? 'selected' : ''}}>PhD</option>
                </select>
                @error('faculty_level')
                    <p class="error-message">{{ $message }}</p>
                @enderror
            </div>

            <div class="button-group">
                <input type="submit" value="Submit">
                <input type="reset" value="Reset">
            </div>
            <div class="btn-link">
                <a href="{{ route('fetch.faculty')}}">Back</a>
            </div>
        </form>
    </div>
</body>
</html>

