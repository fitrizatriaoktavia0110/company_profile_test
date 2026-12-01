@extends('layouts.admin')

@section('title', 'Dashboard')
@section('heading', 'Dashboard')

@section('content')
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-space-md">
        @foreach ([
            ['Layanan', $services, route('admin.services.index')],
            ['Portofolio', $portfolios, route('admin.portfolios.index')],
            ['Lowongan Aktif', $activeCareers, route('admin.careers.index')],
            ['Pesan Belum Dibaca', $unreadMessages, route('admin.messages.index')],
        ] as [$label, $count, $url])
            <a href="{{ $url }}" class="rounded-2xl bg-surface-container-lowest p-space-xl shadow-xs hover:shadow-md transition-shadow">
                <p class="font-category-eyebrow text-category-eyebrow text-on-surface-variant uppercase tracking-widest font-bold">{{ $label }}</p>
                <p class="font-display-xl text-display-xl font-extrabold text-primary mt-space-sm">{{ $count }}</p>
            </a>
        @endforeach
    </div>

    <div class="mt-space-xl rounded-2xl bg-surface-container-lowest p-space-xl shadow-xs">
        <h2 class="font-headline-sm text-headline-sm font-bold text-primary mb-space-md">Pintasan</h2>
        <div class="flex flex-wrap gap-space-sm font-label-md text-label-md">
            <a class="rounded-lg bg-primary-container px-space-md py-space-sm text-on-primary" href="{{ route('admin.services.create') }}">+ Layanan</a>
            <a class="rounded-lg bg-primary-container px-space-md py-space-sm text-on-primary" href="{{ route('admin.portfolios.create') }}">+ Portofolio</a>
            <a class="rounded-lg bg-primary-container px-space-md py-space-sm text-on-primary" href="{{ route('admin.careers.create') }}">+ Lowongan</a>
            <a class="rounded-lg bg-secondary-container px-space-md py-space-sm text-primary-container" href="{{ route('admin.settings.edit') }}">Pengaturan Situs</a>
        </div>
    </div>
@endsection
