<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'TaskFlow') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-[#111111] text-[#f0f0f0]">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-[#111111]">
            <div class="mb-6">
                <a href="/" class="text-2xl font-bold text-indigo-400 tracking-tight">TaskFlow</a>
            </div>

            <div class="w-full sm:max-w-md px-6 py-8 bg-[#1a1a1a] border border-[#2a2a2a] overflow-hidden sm:rounded-md">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
