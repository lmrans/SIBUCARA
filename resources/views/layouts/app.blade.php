<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        @php
            $pageTitle = isset($header) ? trim(preg_replace('/\s+/', ' ', strip_tags((string) $header))) : '';
        @endphp
        <title>{{ $pageTitle !== '' ? $pageTitle.' | ' : '' }}{{ config('app.name', 'SIBUCARA PRO') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <style>[x-cloak]{display:none !important;}</style>

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white shadow-sm">
                    <div class="max-w-7xl mx-auto py-4 sm:py-6 px-4 sm:px-6 lg:px-8 break-words">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Flash Message (global, tampil di semua halaman) -->
            @if (collect(['success', 'error', 'warning', 'info'])->contains(fn ($k) => session()->has($k)))
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6 flex flex-col gap-3">
                    <x-flash />
                </div>
            @endif

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>
        </div>
    </body>
</html>
