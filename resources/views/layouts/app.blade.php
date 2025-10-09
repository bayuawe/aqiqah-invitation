<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Laravel') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Birthstone&display=swap" rel="stylesheet">

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body class="flex justify-center bg-blue-400 min-h-screen">
    <div class="w-[390px] min-h-screen bg-gradient-to-tr from-blue-400 to-blue-600 text-white text-center relative overflow-hidden flex flex-col justify-center items-center">

        @include('components.cloud-top')

        <div class="px-4 flex flex-col items-center">
            @yield('content')
        </div>

        @include('components.cloud-bottom')

    </div>
</body>
</html>
