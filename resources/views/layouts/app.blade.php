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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">


    @vite('resources/css/app.css')
    @vite('resources/js/app.js')

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>

<body class="flex justify-center bg-pink-200 min-h-screen">
    <div
        class="w-[390px] min-h-screen bg-gradient-to-br from-pink-400 via-pink-300 to-amber-300 text-white text-center relative overflow-hidden flex flex-col">

        @include('components.cloud-top')

        <div class="flex-1 px-4 flex flex-col items-center py-16">
            @yield('content')
        </div>
        @stack('scripts')

        <div class="relative mt-auto">
            @include('components.cloud-bottom')
        </div>

    </div>
</body>

</html>
