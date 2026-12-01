@extends('layouts.admin')

@section('title', 'Layanan')
@section('heading', 'Layanan')

@section('content')
    <div class="mb-space-md">
        <a href="{{ route('admin.services.create') }}" class="inline-block rounded-lg bg-primary-container px-space-xl py-space-sm font-label-md text-label-md font-bold uppercase text-on-primary">+ Tambah Layanan</a>
    </div>

    <div class="rounded-2xl bg-surface-container-lowest p-space-xl shadow-xs overflow-x-auto">
        <table class="w-full text-left font-body-sm text-body-sm">
            <thead class="font-label-sm text-label-sm uppercase tracking-wider text-on-surface-variant">
                <tr>
                    <th class="pb-space-sm">Urutan</th>
                    <th class="pb-space-sm">Judul</th>
                    <th class="pb-space-sm">Slug</th>
                    <th class="pb-space-sm">Status</th>
                    <th class="pb-space-sm">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($services as $service)
                    <tr class="border-t border-outline/20">
                        <td class="py-space-sm">{{ $service->sort_order }}</td>
                        <td class="py-space-sm font-bold">{{ $service->title }}</td>
                        <td class="py-space-sm">{{ $service->slug }}</td>
                        <td class="py-space-sm">{{ $service->is_active ? 'Aktif' : 'Nonaktif' }}</td>
                        <td class="py-space-sm">
                            <div class="flex items-center gap-space-md">
                                <a href="{{ route('admin.services.edit', $service) }}" class="font-label-sm text-label-sm font-bold text-primary underline">Edit</a>
                                <form method="POST" action="{{ route('admin.services.destroy', $service) }}" onsubmit="return confirm('Hapus layanan {{ $service->title }}?')">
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
