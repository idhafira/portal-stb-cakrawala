<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Sekolah Tinggi Bisnis Cakrawala')</title>
    <meta name="description" content="@yield('meta_description', 'Sekolah Tinggi Bisnis Cakrawala (STB Cakrawala) — kurikulum bisnis terapan, mentor industri, dan inkubator startup mahasiswa.')">
    <meta name="theme-color" content="#0D2A4D">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="min-h-screen bg-surface font-sans text-slate-900 antialiased">
    <a href="#konten"
       class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[100] focus:inline-flex focus:min-h-11 focus:items-center focus:rounded-xl focus:bg-navy-900 focus:px-5 focus:py-3 focus:text-sm focus:font-semibold focus:text-white focus:outline-none focus:ring-2 focus:ring-gold-400 focus:ring-offset-2">
        Lewati ke konten utama
    </a>

    <x-navbar />

    <main id="konten" tabindex="-1">
        @yield('content')
    </main>

    <x-footer />

    @stack('scripts')
</body>
</html>
