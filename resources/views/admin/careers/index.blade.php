@extends('layouts.admin')

@section('title', 'Lowongan')
@section('heading', 'Lowongan')

@section('content')
    <div class="mb-space-md">
        <a href="{{ route('admin.careers.create') }}" class="inline-block rounded-lg bg-primary-container px-space-xl py-space-sm font-label-md text-label-md font-bold uppercase text-on-primary">+ Tambah Lowongan</a>
    </div>

    <div class="rounded-2xl bg-surface-container-lowest p-space-xl shadow-xs overflow-x-auto">
        <table class="w-full text-left font-body-sm text-body-sm">
            <thead class="font-label-sm text-label-sm uppercase tracking-wider text-on-surface-variant">
                <tr>
                    <th class="pb-space-sm">Judul</th>
                    <th class="pb-space-sm">Departemen</th>
                    <th class="pb-space-sm">Lokasi</th>
                    <th class="pb-space-sm">Tipe</th>
                    <th class="pb-space-sm">Deadline</th>
                    <th class="pb-space-sm">Status</th>
                    <th class="pb-space-sm">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($careers as $career)
                    <tr class="border-t border-outline/20">
                        <td class="py-space-sm font-bold">{{ $career->title }}</td>
                        <td class="py-space-sm">{{ $career->department ?? '—' }}</td>
                        <td class="py-space-sm">{{ $career->location }}</td>
                        <td class="py-space-sm">{{ $career->employment_type }}</td>
                        <td class="py-space-sm">{{ $career->deadline?->format('d M Y') ?? '—' }}</td>
                        <td class="py-space-sm">{{ $career->is_active ? 'Aktif' : 'Nonaktif' }}</td>
                        <td class="py-space-sm">
                            <div class="flex items-center gap-space-md">
                                <a href="{{ route('admin.careers.edit', $career) }}" class="font-label-sm text-label-sm font-bold text-primary underline">Edit</a>
                                <form method="POST" action="{{ route('admin.careers.destroy', $career) }}" onsubmit="return confirm('Hapus lowongan {{ $career->title }}?')">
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
