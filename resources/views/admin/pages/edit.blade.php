@extends('layouts.admin')

@section('title', 'Edit Halaman')
@section('heading', 'Edit Halaman: '.$page->title)

@section('content')
    <form method="POST" action="{{ route('admin.pages.update', $page) }}" enctype="multipart/form-data" class="rounded-2xl bg-surface-container-lowest p-space-xl shadow-xs grid grid-cols-1 md:grid-cols-2 gap-space-md mb-space-md">
        @csrf
        @method('PUT')
        <h2 class="md:col-span-2 font-headline-md text-headline-md font-bold text-primary">Detail Halaman</h2>
        <x-admin.input name="title" label="Judul" :value="$page->title" required />
        <x-admin.input name="slug" label="Slug" :value="$page->slug" required />
        <x-admin.input name="meta_title" label="Meta Title" :value="$page->meta_title" />
        <x-admin.input name="meta_description" label="Meta Description" :value="$page->meta_description" />
        <x-admin.file name="banner_image" label="Banner" :current="$page->banner_image" />
        <x-admin.checkbox name="is_published" label="Published" :checked="$page->is_published" />
        <div class="md:col-span-2">
            <button type="submit" class="rounded-lg bg-primary-container px-space-xl py-space-sm font-label-md text-label-md font-bold uppercase text-on-primary">Simpan Halaman</button>
        </div>
    </form>

    <div class="rounded-2xl bg-surface-container-lowest p-space-xl shadow-xs">
        <h2 class="font-headline-md text-headline-md font-bold text-primary mb-space-md">Section ({{ $page->sections->count() }})</h2>

        <table class="w-full text-left font-body-sm text-body-sm mb-space-md">
            <thead class="font-label-sm text-label-sm uppercase tracking-wider text-on-surface-variant">
                <tr>
                    <th class="pb-space-sm">Urutan</th>
                    <th class="pb-space-sm">Key</th>
                    <th class="pb-space-sm">Judul</th>
                    <th class="pb-space-sm">Status</th>
                    <th class="pb-space-sm">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($page->sections as $section)
                    <tr class="border-t border-outline/20">
                        <td class="py-space-sm">{{ $section->sort_order }}</td>
                        <td class="py-space-sm">{{ $section->section_key }}</td>
                        <td class="py-space-sm font-bold">{{ $section->title }}</td>
                        <td class="py-space-sm">{{ $section->is_active ? 'Aktif' : 'Nonaktif' }}</td>
                        <td class="py-space-sm">
                            <div class="flex items-center gap-space-md">
                                <a href="{{ route('admin.pages.sections.edit', [$page, $section]) }}" class="font-label-sm text-label-sm font-bold text-primary underline">Edit</a>
                                <form method="POST" action="{{ route('admin.pages.sections.destroy', [$page, $section]) }}" onsubmit="return confirm('Hapus section {{ $section->section_key }}?')">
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

        <details class="border-t border-outline/20 pt-space-md">
            <summary class="cursor-pointer font-label-md text-label-md font-bold text-primary">+ Tambah Section</summary>
            <form method="POST" action="{{ route('admin.pages.sections.store', $page) }}" enctype="multipart/form-data" class="mt-space-md grid grid-cols-1 md:grid-cols-2 gap-space-md">
                @csrf
                @include('admin.pages._section-fields', ['section' => new \App\Models\PageSection])
                <div class="md:col-span-2">
                    <button type="submit" class="rounded-lg bg-primary-container px-space-xl py-space-sm font-label-md text-label-md font-bold uppercase text-on-primary">Tambah Section</button>
                </div>
            </form>
        </details>
    </div>
@endsection
