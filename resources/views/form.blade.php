<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Student Form</title>
    <link rel="stylesheet" href="{{ asset('assets/css_style/style.css')}}">
</head>
<body>
    
    <div class="form-container">
        <h2>Student Information Form</h2>
        <form action=" {{ route("save.page")}} " method="POST">
            @csrf
            {{-- <input type="hidden" name="_token" value="{{ csrf_token() }}">  --}}
            <label for="username">User Name:</label>
            <input type="text" id="username" name="username" required>

            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required>

            <label>Discipline:</label>
            <div class="checkbox-group">
                <label><input type="checkbox" name="courses[]" value="Mathematics"> Mathematics</label>
                <label><input type="checkbox" name="courses[]" value="Science"> Science</label>
                <label><input type="checkbox" name="courses[]" value="English"> English</label>
                <label><input type="checkbox" name="courses[]" value="Computer"> Computer</label>
            </div>

            <label for="program">Program:</label>
            <select id="program" name="program" required>
                <option value="">Select Program</option> 
                <option value="Undergraduate">Undergraduate</option>
                <option value="Graduate">Graduate</option>
                <option value="Diploma">Diploma</option>
            </select>

            <label>Admission Criteria:</label>
            <div class="radio-group">
                <label><input type="radio" name="admission_criteria" value="Open" required> Open</label>
                <label><input type="radio" name="admission_criteria" value="Self"> Self</label>
                <label><input type="radio" name="admission_criteria" value="FATA"> FATA</label>
            </div>

            <button type="submit">Submit</button>
        </form>
    </div>
</body>
</html>