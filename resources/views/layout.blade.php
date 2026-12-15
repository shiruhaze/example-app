<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>
<body class="bg-gray-100">
    <div class="container h-16 w-full">
    @include('navbar')
    </div>
    
    <div class="h-full w-full mt-12 ml-10">
        @yield('content')
    </div>
    
</body>
</html>

