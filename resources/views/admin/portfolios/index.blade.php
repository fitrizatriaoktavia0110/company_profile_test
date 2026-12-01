@extends('layouts.admin')

@section('title', 'Portofolio')
@section('heading', 'Portofolio')

@section('content')
    <div class="mb-space-md flex items-center gap-space-md">
        <a href="{{ route('admin.portfolios.create') }}" class="inline-block rounded-lg bg-primary-container px-space-xl py-space-sm font-label-md text-label-md font-bold uppercase text-on-primary">+ Tambah Portofolio</a>
        <a href="{{ route('admin.customers.index') }}" class="font-label-sm text-label-sm font-bold text-primary underline">Kelola Pelanggan</a>
    </div>

    <div class="rounded-2xl bg-surface-container-lowest p-space-xl shadow-xs overflow-x-auto">
        <table class="w-full text-left font-body-sm text-body-sm">
            <thead class="font-label-sm text-label-sm uppercase tracking-wider text-on-surface-variant">
                <tr>
                    <th class="pb-space-sm">Urutan</th>
                    <th class="pb-space-sm">Judul</th>
                    <th class="pb-space-sm">Layanan</th>
                    <th class="pb-space-sm">Klien</th>
                    <th class="pb-space-sm">Status</th>
                    <th class="pb-space-sm">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($portfolios as $portfolio)
                    <tr class="border-t border-outline/20">
                        <td class="py-space-sm">{{ $portfolio->sort_order }}</td>
                        <td class="py-space-sm font-bold">{{ $portfolio->title }}</td>
                        <td class="py-space-sm">{{ $portfolio->service?->title ?? '—' }}</td>
                        <td class="py-space-sm">{{ $portfolio->client_name ?? '—' }}</td>
                        <td class="py-space-sm">{{ $portfolio->is_active ? 'Aktif' : 'Nonaktif' }}</td>
                        <td class="py-space-sm">
                            <div class="flex items-center gap-space-md">
                                <a href="{{ route('admin.portfolios.edit', $portfolio) }}" class="font-label-sm text-label-sm font-bold text-primary underline">Edit</a>
                                <form method="POST" action="{{ route('admin.portfolios.destroy', $portfolio) }}" onsubmit="return confirm('Hapus portofolio {{ $portfolio->title }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="font-label-sm text-label-sm font-bold underline" style="color: #B91C1C;">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
