<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Welcome Page</title>
    <style>
        .success {
            background: lightgreen;
            color:green;
            padding: 3px 10px;
            border-radius: 3px;
            display: inline-block;
            margin:10px;
        }
        </style>
</head>
<body>
    <x-message-banner class="success"> User Login Successfully </x-message-banner>
        <x-input type="email" name="email" label="Email Address" placeholder="your@email.com" required/>

    <ul>
        <li><a href=" {{ route("post.page")}} ">Post Page</a></li>
        <li><a href=" {{ route("contact.page")}} ">Contact Page</a></li>
        
        <li><a href="post.page">Post Page</a></li>
        <li><a href=" {{ route("contact.page")}} ">Contact Page</a></li>
    </ul>
</body>
</html>