<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Student Data</title>
    <style>
        table {
            margin-left: 80px;
            margin-top: 30px;

        }
    </style>
</head>
<body>
    <table border = 2 cellspacing = "0">
        <tr>
            <th colspan="5"><h3>Student Data</h3></th>
        </tr>
        <tr>
            <th>Name : </th>
            <th>Email : </th>
            <th>Courses : </th>
            <th>Program : </th>
            <th>Admission Criteria : </th>
        </tr>
        <tr>
            <td>{{ $username }}</td>
            <td>{{ $email }}</td>
            <td>{{ $courses }}</td>
            <td>{{ $program }}</td>
            <td>{{ $admission_criteria }}</td>
        </tr>
</body>
</html>