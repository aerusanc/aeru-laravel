<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex,nofollow">
    <title>@yield('title', 'Admin') — Aeru Studio</title>
    <link rel="icon" href="{{ asset('favicon.png') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.1/dist/cdn.min.js"></script>
</head>
<body class="min-h-screen bg-neutral-100 font-sans text-black">
    <header class="bg-black text-white" x-data="{ open: false }">
        <div class="container-page flex h-14 items-center justify-between">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                <img src="{{ asset('assets/white.png') }}" alt="Aeru Studio" class="h-6 w-auto">
                <span class="text-sm tracking-wide text-neutral-400">ADMIN</span>
            </a>
            <button type="button" class="p-2 md:hidden" @click="open = !open" aria-label="Menu">&#9776;</button>
            <nav class="hidden items-center gap-6 md:flex">
                @include('admin.nav')
            </nav>
        </div>
        <nav x-show="open" x-cloak class="container-page flex flex-col gap-3 border-t border-neutral-800 py-4 md:hidden">
            @include('admin.nav')
        </nav>
    </header>

    @if (session('success') || session('error'))
        <div class="{{ session('error') ? 'bg-red-600' : 'bg-green-700' }} px-4 py-3 text-center text-white">{{ session('error') ?? session('success') }}</div>
    @endif

    <main class="container-page py-8">@yield('content')</main>
</body>
</html>
