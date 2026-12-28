<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>Maintenance Reminder</title>
        <link rel="manifest" href="/manifest.webmanifest">
        <meta name="theme-color" content="#1f2937">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <script src="/pwa.js" defer></script>
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100">
            @include('layouts.navigation')
            @isset($header)
                <header class="bg-white shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4">{{ $header }}</div>
                </header>
            @endisset
            <main>{{ $slot }}</main>
        </div>
    </body>
</html>
