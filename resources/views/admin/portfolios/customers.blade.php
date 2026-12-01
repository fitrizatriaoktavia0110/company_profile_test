@extends('layouts.admin')

@section('title', 'Pelanggan Portofolio')
@section('heading', 'Pelanggan Portofolio')

@section('content')
    <div class="rounded-2xl bg-surface-container-lowest p-space-xl shadow-xs mb-space-md">
        <details>
            <summary class="cursor-pointer font-label-md text-label-md font-bold text-primary">+ Tambah Pelanggan</summary>
            <form method="POST" action="{{ route('admin.customers.store') }}" class="mt-space-md grid grid-cols-1 md:grid-cols-2 gap-space-md">
                @csrf
                <x-admin.input name="company_name" label="Nama Perusahaan" required />
                <x-admin.input name="logo" label="Path/URL Logo" placeholder="customers/logo.png" />
                <x-admin.input name="website_url" label="Website" type="url" />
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
                    <th class="pb-space-sm">Perusahaan</th>
                    <th class="pb-space-sm">Website</th>
                    <th class="pb-space-sm">Status</th>
                    <th class="pb-space-sm">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($customers as $customer)
                    <tr class="border-t border-outline/20 align-top">
                        <td class="py-space-sm">{{ $customer->sort_order }}</td>
                        <td class="py-space-sm font-bold">{{ $customer->company_name }}</td>
                        <td class="py-space-sm">{{ $customer->website_url ?? '—' }}</td>
                        <td class="py-space-sm">{{ $customer->is_active ? 'Aktif' : 'Nonaktif' }}</td>
                        <td class="py-space-sm">
                            <details>
                                <summary class="cursor-pointer font-label-sm text-label-sm font-bold text-primary underline">Edit</summary>
                                <form method="POST" action="{{ route('admin.customers.update', $customer) }}" class="mt-space-sm flex flex-col gap-space-sm min-w-64">
                                    @csrf
                                    @method('PUT')
                                    <x-admin.input name="company_name" label="Nama Perusahaan" :value="$customer->company_name" required />
                                    <x-admin.input name="logo" label="Path/URL Logo" :value="$customer->logo" />
                                    <x-admin.input name="website_url" label="Website" type="url" :value="$customer->website_url" />
                                    <x-admin.input name="sort_order" label="Urutan" type="number" :value="$customer->sort_order" />
                                    <x-admin.checkbox name="is_active" label="Aktif" :checked="$customer->is_active" />
                                    <button type="submit" class="rounded-lg bg-primary-container px-space-md py-space-xs font-label-sm text-label-sm font-bold uppercase text-on-primary">Simpan</button>
                                </form>
                            </details>
                            <form method="POST" action="{{ route('admin.customers.destroy', $customer) }}" class="mt-space-xs" onsubmit="return confirm('Hapus pelanggan {{ $customer->company_name }}?')">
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
