<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <!-- Add this in your <head> section -->
    <title>Laravel Components</title>
</head>
<body>
    <h2>Components In Laravel </h2>
    {{-- Input Components --}}
    <x-input type="email" name="email" label="Email Address" placeholder="your@email.com" required/>
    {{-- Dropdown Component --}}
    <x-dropdown 
    name="City" 
    label="Select Your City"
    :options="[
        'us' => 'Mardan',
        'ca' => 'Peshawer',
        'uk' => 'Takht Bhai'
    ]" 
    {{-- selected="us" --}}
    required
    placeholder="Choose a city"
    />

    {{-- Button Component --}}
    <x-button type="submit" class="btn-success">
    Save
    </x-button>

    <x-button type="button" class="btn-outline-danger" >
        Delete
    </x-button>
    <x-button type="reset" class="btn-outline-danger">
        Reset
    </x-button>

</body>
</html>