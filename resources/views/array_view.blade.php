<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Array Data</title>
    <style>
        h3 {
            margin-left: 80px;
            margin-bottom: -22px;
            border-bottom:3px solid black;
            display: inline
        }
        table {
            margin-top: 10px;
            width: 340px;
            border-radius: 4px;
            margin-bottom: 20px
        }
        td {
            text-align: center;
        }
    </style>
</head>
<body>
    <h3>Content Of Array</h3>
    <table border = "2" cellspacing = "0">
        <thead>
            <tr>
                <th>Key</th>
                <th>Values</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($student as $item => $value) 
            <tr>
                <td>{{ $item }}</td>
                <td>{{ $value }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <h3>Contents Of Simple Array</h3>
    <table border="2" cellspacing = "0">
        <tr>
            <th>Mobile Phones</th>
        </tr>
        @foreach ($indexed as $content)
            <tr>
                <td>{{ $content }}</td>
            </tr>
        @endforeach
</body>
</html>
