<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Faculty</title>
    <link rel="stylesheet" href="{{ asset('assets/css_style/faculty.css') }}">
    {{-- <style>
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
    </style> --}}
</head>
<body>
    <div class="container">
        <h2>Update Faculty</h2>
        <form action="{{ route('update.data',$single_user->id)}}" method="POST">
            @csrf
            <div>
                <label for="name">Faculty Name:</label>
                <input type="text" id="name" name="f_name" placeholder="Enter Faculty Name" value="{{ $single_user->f_name }}">
            </div>

            <div>
                <label>Your Gender:</label>
                <div class="form-inline">
                    <label for="male"><input type="radio" id="male" name="f_gender" value="male" {{ $single_user->f_gender == 'male' ? 'checked' : '' }}> Male</label>
                    <label for="female"><input type="radio" id="female" name="f_gender" value="female" {{ $single_user->f_gender == 'female' ? 'checked' : ''}}> Female</label>
                </div>
            </div>

            <div>
                <label for="email">Faculty Email:</label>
                <input type="email" id="email" name="f_email" placeholder="Enter Faculty Email" value="{{ $single_user->f_email }}">
                
            </div>

            <div>
                <label for="password">Enter Your Password:</label>
                <input type="password" id="password" name="password" placeholder="Enter Your Password"  >
                
            </div>

            <div>
                <label for="confirm_password">Confirm Your Password:</label>
                <input type="password" id="confirm_password" name="confirm_password" placeholder="Confirm Your Password">
               
            </div>

            <div>
                <label for="number">Contact Number:</label>
                <input type="text" id="number" name="contact_number" placeholder="Enter Contact Number" value="{{ $single_user->contact_number }}">
                
            </div>

            <div>
                <label>Assign:</label>
                <div class="form-inline">
                    <label><input type="checkbox" name="courses[]" value="Mathematics" {{ in_array('Mathematics', json_decode($single_user->courses ?? '[]')) ? 'checked' : '' }}> Mathematics</label>
                    <label><input type="checkbox" name="courses[]" value="Physics" {{ in_array('Physics', json_decode($single_user->courses ?? '[]')) ? 'checked' : ''}}> Physics</label>
                    <label><input type="checkbox" name="courses[]" value="Chemistry" {{ in_array('Chemistry',json_decode($single_user->courses ?? '[]')) ? 'checked' : ''}}> Chemistry</label>
                    <label><input type="checkbox" name="courses[]" value="Biology" {{ in_array('Biology',json_decode($single_user->courses ?? '[]')) ? 'checked' : ''}}> Biology</label>
                    
                </div>
            </div>

            <div>
                <label for="level">Teaching Level:</label>
                <select name="f_level" id="level">
                    <option value="undergraduate" {{$single_user->f_level=='undergraduate'?'selected':''}}>Undergraduate</option>
                    <option value="postgraduate" {{$single_user->f_level=='postgraduate'?'selected':''}}>Postgraduate</option>
                    <option value="phd" {{$single_user->f_level=='phd'?'selected':''}}>PhD</option>
                </select>
              
            </div>

            <div class="button-group">
                <input type="submit" value="Update">
                <input type="reset" value="Reset">
            </div>
        </form>
    </div>
</body>
</html>