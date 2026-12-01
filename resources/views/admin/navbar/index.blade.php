@extends('layouts.admin')

@section('title', 'Navigasi')
@section('heading', 'Navigasi')

@section('content')
    <div class="rounded-2xl bg-surface-container-lowest p-space-xl shadow-xs mb-space-md">
        <details>
            <summary class="cursor-pointer font-label-md text-label-md font-bold text-primary">+ Tambah Menu</summary>
            <form method="POST" action="{{ route('admin.navbar.store') }}" class="mt-space-md grid grid-cols-1 md:grid-cols-2 gap-space-md">
                @csrf
                <x-admin.input name="label" label="Label" required />
                <x-admin.input name="url" label="URL" required placeholder="/tentang" />
                <x-admin.select name="parent_id" label="Induk" :options="$parents->pluck('label', 'id')" placeholder="— Menu Utama —" />
                <x-admin.select name="target" label="Target" :options="['_self' => 'Tab sama', '_blank' => 'Tab baru']" selected="_self" />
                <x-admin.input name="sort_order" label="Urutan" type="number" value="0" />
                <x-admin.checkbox name="is_active" label="Aktif" :checked="true" />
                <div class="md:col-span-2">
                    <button type="submit" class="rounded-lg bg-primary-container px-space-xl py-space-sm font-label-md text-label-md font-bold uppercase text-on-primary">Simpan</button>
                </div>
            </form>
        </details>
    </div>

    <div class="rounded-2xl bg-surface-container-lowest p-space-xl shadow-xs overflow-x-auto">
        <table class="w-full text-left font-body-sm text-body-sm">
            <thead class="font-label-sm text-label-sm uppercase tracking-wider text-on-surface-variant">
                <tr>
                    <th class="pb-space-sm">Urutan</th>
                    <th class="pb-space-sm">Label</th>
                    <th class="pb-space-sm">URL</th>
                    <th class="pb-space-sm">Induk</th>
                    <th class="pb-space-sm">Target</th>
                    <th class="pb-space-sm">Status</th>
                    <th class="pb-space-sm">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($items as $item)
                    <tr class="border-t border-outline/20 align-top">
                        <td class="py-space-sm">{{ $item->sort_order }}</td>
                        <td class="py-space-sm font-bold">{{ $item->parent_id ? '— '.$item->label : $item->label }}</td>
                        <td class="py-space-sm">{{ $item->url }}</td>
                        <td class="py-space-sm">{{ $item->parent?->label ?? '—' }}</td>
                        <td class="py-space-sm">{{ $item->target }}</td>
                        <td class="py-space-sm">
                            <form method="POST" action="{{ route('admin.navbar.toggle', $item) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="rounded-lg px-space-sm py-space-xs font-label-sm text-label-sm font-bold {{ $item->is_active ? 'bg-green-100 text-green-800' : 'bg-surface-container text-on-surface-variant' }}">
                                    {{ $item->is_active ? 'Aktif' : 'Nonaktif' }}
                                </button>
                            </form>
                        </td>
                        <td class="py-space-sm">
                            <details>
                                <summary class="cursor-pointer font-label-sm text-label-sm font-bold text-primary underline">Edit</summary>
                                <form method="POST" action="{{ route('admin.navbar.update', $item) }}" class="mt-space-sm flex flex-col gap-space-sm min-w-64">
                                    @csrf
                                    @method('PUT')
                                    <x-admin.input name="label" label="Label" :value="$item->label" required />
                                    <x-admin.input name="url" label="URL" :value="$item->url" required />
                                    <x-admin.select name="parent_id" label="Induk" :options="$parents->where('id', '!=', $item->id)->pluck('label', 'id')" :selected="$item->parent_id" placeholder="— Menu Utama —" />
                                    <x-admin.select name="target" label="Target" :options="['_self' => 'Tab sama', '_blank' => 'Tab baru']" :selected="$item->target" />
                                    <x-admin.input name="sort_order" label="Urutan" type="number" :value="$item->sort_order" />
                                    <x-admin.checkbox name="is_active" label="Aktif" :checked="$item->is_active" />
                                    <button type="submit" class="rounded-lg bg-primary-container px-space-md py-space-xs font-label-sm text-label-sm font-bold uppercase text-on-primary">Simpan</button>
                                </form>
                            </details>
                            <form method="POST" action="{{ route('admin.navbar.destroy', $item) }}" class="mt-space-xs" onsubmit="return confirm('Hapus menu {{ $item->label }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="font-label-sm text-label-sm font-bold underline" style="color: #B91C1C;">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
