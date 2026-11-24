@props(['maxWidth' => 'max-w-md'])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'SIMWT') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800,900&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased bg-[#f5f7f5] selection:bg-[#00873e] selection:text-white relative min-h-screen">
        {{-- Subtle industrial grid accent --}}
        <div class="fixed inset-0 pointer-events-none opacity-[0.035] bg-[radial-gradient(#1a3c2e_1px,transparent_1px)] [background-size:20px_20px]" aria-hidden="true"></div>

        <div class="relative min-h-screen flex flex-col justify-center items-center py-4 sm:py-6 lg:py-8 px-4 sm:px-6 lg:px-8">
            <div {{ $attributes->merge(['class' => 'w-full ' . ($maxWidth ?? 'max-w-md')]) }}>
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
