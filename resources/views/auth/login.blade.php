<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk | PT. Durio Indigo</title>
    <link rel="icon" href="{{ asset('assets/images/durioLogo.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-surface font-body-md text-body-md text-on-surface antialiased flex items-center justify-center px-margin" style="min-height: 100vh;">
    <div class="w-full max-w-md bg-surface-container-lowest rounded-2xl shadow-md p-space-xl">
        <div class="flex items-center gap-space-sm mb-space-xl">
            <img alt="Durio Indigo" class="h-10 w-auto object-contain" src="{{ asset('assets/images/durioLogo.png') }}">
            <span class="font-headline-sm text-headline-sm font-bold text-primary">Admin Panel</span>
        </div>

        @if ($errors->any())
            <div class="mb-space-md rounded-lg bg-surface-container px-space-md py-space-sm font-body-sm text-body-sm" style="color: #B91C1C;">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="flex flex-col gap-space-md">
            @csrf
            <div class="flex flex-col gap-space-xs">
                <label class="font-label-md text-label-md font-bold text-primary" for="email">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="Masukkan alamat email Anda" class="w-full rounded-lg border border-outline/40 bg-surface-container-lowest px-space-md py-space-md font-body-md text-body-md text-on-surface outline-none focus:border-primary focus:ring-2 focus:ring-primary/10">
            </div>
            <div class="flex flex-col gap-space-xs">
                <label class="font-label-md text-label-md font-bold text-primary" for="password">Password</label>
                <input id="password" name="password" type="password" required autocomplete="current-password" placeholder="Masukkan password" class="w-full rounded-lg border border-outline/40 bg-surface-container-lowest px-space-md py-space-md font-body-md text-body-md text-on-surface outline-none focus:border-primary focus:ring-2 focus:ring-primary/10">
            </div>
            <label class="flex items-center gap-space-sm font-body-sm text-body-sm text-on-surface-variant">
                <input name="remember" type="checkbox" value="1" class="rounded border-outline/40 text-primary">
                Ingat saya
            </label>
            <button type="submit" class="w-full inline-flex items-center justify-center px-space-xl py-space-md bg-primary-container hover:bg-primary text-on-primary font-label-md text-label-md font-bold uppercase tracking-wider rounded-lg transition-colors">
                Masuk
            </button>
        </form>
    </div>
</body>
</html>
