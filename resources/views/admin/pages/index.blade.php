@extends('layouts.admin')

@section('title', 'Halaman')
@section('heading', 'Halaman')

@section('content')
    <div class="rounded-2xl bg-surface-container-lowest p-space-xl shadow-xs mb-space-md">
        <details>
            <summary class="cursor-pointer font-label-md text-label-md font-bold text-primary">+ Tambah Halaman</summary>
            <form method="POST" action="{{ route('admin.pages.store') }}" class="mt-space-md grid grid-cols-1 md:grid-cols-3 gap-space-md items-end">
                @csrf
                <x-admin.input name="title" label="Judul" required />
                <x-admin.input name="slug" label="Slug (opsional, auto dari judul)" />
                <div>
                    <button type="submit" class="rounded-lg bg-primary-container px-space-xl py-space-sm font-label-md text-label-md font-bold uppercase text-on-primary">Buat</button>
                </div>
            </form>
            <p class="mt-space-xs font-body-sm text-body-sm text-on-surface-variant">Setelah dibuat, isi banner dan section halaman di halaman edit.</p>
        </details>
    </div>

    <div class="rounded-2xl bg-surface-container-lowest p-space-xl shadow-xs overflow-x-auto">
        <table class="w-full text-left font-body-sm text-body-sm">
            <thead class="font-label-sm text-label-sm uppercase tracking-wider text-on-surface-variant">
                <tr>
                    <th class="pb-space-sm">Judul</th>
                    <th class="pb-space-sm">Slug</th>
                    <th class="pb-space-sm">Section</th>
                    <th class="pb-space-sm">Status</th>
                    <th class="pb-space-sm">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($pages as $page)
                    <tr class="border-t border-outline/20">
                        <td class="py-space-sm font-bold">{{ $page->title }}</td>
                        <td class="py-space-sm">/{{ $page->slug }}</td>
                        <td class="py-space-sm">{{ $page->sections_count }}</td>
                        <td class="py-space-sm">{{ $page->is_published ? 'Published' : 'Draft' }}</td>
                        <td class="py-space-sm">
                            <div class="flex items-center gap-space-md">
                                <a href="{{ route('admin.pages.edit', $page) }}" class="font-label-sm text-label-sm font-bold text-primary underline">Edit</a>
                                <form method="POST" action="{{ route('admin.pages.destroy', $page) }}" onsubmit="return confirm('Hapus halaman {{ $page->title }} beserta semua section-nya?')">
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
