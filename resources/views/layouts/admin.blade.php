<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') | PT. Durio Indigo</title>
    <link rel="icon" href="{{ asset('assets/images/durioLogo.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&amp;display=swap">
</head>
<body class="bg-surface-container-low font-body-md text-body-md text-on-surface antialiased">
@php
    $role = auth()->user()->role;
    $nav = collect([
        ['admin.dashboard', 'Dashboard', 'admin.dashboard', null],
        ['admin.navbar.index', 'Navigasi', 'admin.navbar.*', ['Editor']],
        ['admin.pages.index', 'Halaman', 'admin.pages.*', ['Editor']],
        ['admin.visual-editor.index', 'Visual Editor', 'admin.visual-editor.*', ['Editor']],
        ['admin.services.index', 'Layanan', 'admin.services.*', ['Editor']],
        ['admin.portfolios.index', 'Portofolio', 'admin.portfolios.*', ['Editor']],
        ['admin.customers.index', 'Pelanggan', 'admin.customers.*', ['Editor']],
        ['admin.careers.index', 'Karir', 'admin.careers.*', ['HR Manager']],
        ['admin.messages.index', 'Pesan', 'admin.messages.*', ['HR Manager']],
        ['admin.settings.edit', 'Pengaturan', 'admin.settings.*', ['Editor']],
    ])->filter(fn ($item) => $role === 'Super Admin' || $item[3] === null || in_array($role, $item[3], true));
@endphp
<div class="flex min-h-screen">
    <aside class="hidden md:flex w-64 shrink-0 bg-primary-container text-on-primary flex-col">
        <div class="px-space-md py-space-lg flex items-center gap-space-sm border-b border-white/10">
            <img class="h-9 w-auto object-contain" src="{{ asset('assets/images/durioLogo.png') }}" alt="Durio Indigo">
            <span class="font-label-md text-label-md font-bold uppercase tracking-widest text-secondary-container">Admin</span>
        </div>
        <nav class="flex-1 px-space-sm py-space-md flex flex-col gap-1 font-label-md text-label-md">
            @foreach ($nav as [$route, $label, $pattern])
                <a href="{{ route($route) }}"
                   class="flex items-center rounded-lg px-space-md py-space-sm transition-colors {{ request()->routeIs($pattern) ? 'bg-primary text-secondary-container font-bold' : 'text-on-primary/80 hover:bg-primary' }}">
                    {{ $label }}
                </a>
            @endforeach
        </nav>
        <div class="px-space-md py-space-md border-t border-white/10">
            <p class="font-body-sm text-body-sm font-bold text-surface-container-high">{{ auth()->user()->name }}</p>
            <p class="font-body-sm text-body-sm text-on-primary/60">{{ auth()->user()->role }}</p>
            <form method="POST" action="{{ route('logout') }}" class="mt-space-sm">
                @csrf
                <button type="submit" class="w-full rounded-lg border border-white/20 px-space-md py-space-xs font-label-sm text-label-sm font-bold uppercase tracking-wider hover:bg-primary transition-colors">
                    Keluar
                </button>
            </form>
        </div>
    </aside>
    <main class="flex-1 min-w-0">
        <header class="bg-surface-container-lowest border-b border-outline/20 px-space-md md:px-space-xl py-space-md flex items-center justify-between gap-space-md">
            <details class="relative md:hidden">
                <summary class="cursor-pointer list-none rounded-lg border border-outline/30 px-3 py-1.5 font-label-md text-label-md font-bold text-primary">Menu</summary>
                <div class="absolute left-0 top-full mt-2 z-50 flex w-60 flex-col rounded-lg border border-outline/20 bg-surface-container-lowest p-space-sm shadow-lg">
                    @foreach ($nav as [$route, $label, $pattern])
                        <a href="{{ route($route) }}" class="rounded-md px-space-sm py-space-xs font-label-md text-label-md {{ request()->routeIs($pattern) ? 'bg-primary-container text-secondary-container font-bold' : 'text-on-surface-variant' }}">{{ $label }}</a>
                    @endforeach
                    <div class="mt-space-sm border-t border-outline/20 pt-space-sm">
                        <p class="px-space-sm font-body-sm text-body-sm font-bold">{{ auth()->user()->name }}</p>
                        <p class="px-space-sm font-body-sm text-body-sm text-on-surface-variant">{{ auth()->user()->role }}</p>
                        <form method="POST" action="{{ route('logout') }}" class="mt-space-xs px-space-sm pt-space-xs">
                            @csrf
                            <button type="submit" class="w-full rounded-lg border border-outline/30 px-space-md py-space-xs font-label-sm text-label-sm font-bold uppercase">Keluar</button>
                        </form>
                    </div>
                </div>
            </details>
            <h1 class="font-headline-sm text-headline-sm font-bold text-primary truncate">@yield('heading', 'Dashboard')</h1>
            <a href="{{ url('/') }}" target="_blank" class="shrink-0 font-label-md text-label-md font-bold text-primary underline">Lihat Situs</a>
        </header>
        <div class="p-space-xl">
            @if (session('success'))
                <div class="mb-space-md rounded-lg bg-green-100 px-space-md py-space-sm font-body-sm text-body-sm text-green-800">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="mb-space-md rounded-lg bg-surface-container-highest px-space-md py-space-sm font-body-sm text-body-sm" style="color: #B91C1C;">{{ session('error') }}</div>
            @endif
            @yield('content')
        </div>
    </main>
</div>
</body>
</html>
