<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Laman Utama') - Dicci Group</title>
    <meta name="description" content="@yield('description', 'Dicci Group Sdn Bhd - Produk kesihatan berasaskan Timur Tengah')">

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('img/header_img/LogoDicci.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('img/header_img/LogoDicci.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('img/header_img/LogoDicci.png') }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700" rel="stylesheet" />
    <!-- Arabic-style Font for Loading Screen -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&family=Amiri:wght@400;700&display=swap" rel="stylesheet">

    <!-- Loading Screen Inline Styles (Critical) -->
    <style>
        #loading-screen {
            position: fixed !important;
            top: 0 !important;
            left: 0 !important;
            right: 0 !important;
            bottom: 0 !important;
            width: 100vw !important;
            height: 100vh !important;
            z-index: 99999 !important;
        }
        @media (max-width: 1023px) {
            body:has(#loading-screen[style*="display: flex"]) {
                overflow: hidden !important;
            }
        }
    </style>

    <!-- Styles / Scripts -->
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tailwindcss@4.0.0/dist/tailwind.min.css">
        <style>
            html { scroll-behavior: smooth; }
            body { color: #1e293b; background-color: #ffffff; }
            .transition-smooth { transition: all 0.3s ease-in-out; }
        </style>
    @endif
</head>
<body class="antialiased">
    @include('components.loading-screen')
    @include('components.pop-out')
    @include('components.header')

    <main>
        @yield('content')
    </main>

    @include('components.footer')

    @stack('scripts')
</body>
</html>

