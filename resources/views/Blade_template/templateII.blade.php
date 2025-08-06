<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Template II</title>
</head>
<body>
    <h2>Template II</h2>
    @php
        $boolean = true;
        $fruits = [
            "Red" => "Apple",
            "Yellow" => "Mango",
            "Yellow" => "Banana",
            "Green" => "Guava",
        ]
    @endphp
     {{-- @include("Blade_template.templateI") To insert contents of one blade view file into another --}}
     {{-- @include("Blade_template.templateI",['value' => 'Welcome to blade template II'])  --}}
                                                            {{-- we send a value to a blade view file --}}
     @include("Blade_template.templateI",['fruits' => $fruits]) {{-- we send an array to a blade view file --}}
     {{-- @includeWhen($boolean, "Blade_template.templateI") --}} 
                                         {{-- it include the file only when the first parameter is true otherwise it will not included --}}
     {{-- @includeIf("Blade_template.templateI") --}}  
                                                {{-- if this blade file exists then it will be included otherwise it will not throw an error --}}
     {{-- @includeFirst(["Blade_template.templateI", "Blade_template.templateI"]) --}} 
                                                            {{-- it will include the first file that exists --}}
     {{-- @includeUnless(false, "Blade_template.templateI") --}}; 
                                                            {{-- it will include the file unless the first parameter is true --}}
                                                           
    
</body>
</html>
