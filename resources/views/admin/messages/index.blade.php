@extends('layouts.admin')

@section('title', 'Pesan Kontak')
@section('heading', 'Pesan Kontak')

@section('content')
    <div class="flex flex-col gap-space-md">
        @forelse ($messages as $message)
            <div class="rounded-2xl bg-surface-container-lowest p-space-xl shadow-xs">
                <div class="flex flex-wrap items-start justify-between gap-space-sm">
                    <div>
                        <p class="font-label-md text-label-md font-bold text-primary">
                            {{ $message->subject ?: '(tanpa subjek)' }}
                            <span class="ml-space-sm rounded-lg px-space-sm py-space-xs font-label-sm text-label-sm {{ $message->status === 'unread' ? 'bg-secondary-container text-on-surface' : 'bg-surface-container text-on-surface-variant' }}">{{ $message->status }}</span>
                        </p>
                        <p class="font-body-sm text-body-sm text-on-surface-variant">
                            {{ $message->sender_name }} &lt;{{ $message->sender_email }}&gt;
                            @if ($message->sender_phone) · {{ $message->sender_phone }} @endif
                            @if ($message->company_name) · {{ $message->company_name }} @endif
                            · {{ $message->created_at->format('d M Y H:i') }}
                        </p>
                    </div>
                </div>
                <p class="mt-space-sm font-body-md text-body-md whitespace-pre-line">{{ $message->message }}</p>

                <details class="mt-space-md border-t border-outline/20 pt-space-sm">
                    <summary class="cursor-pointer font-label-sm text-label-sm font-bold text-primary">Ubah Status / Catatan</summary>
                    <form method="POST" action="{{ route('admin.messages.update', $message) }}" class="mt-space-sm grid grid-cols-1 md:grid-cols-2 gap-space-md">
                        @csrf
                        @method('PUT')
                        <x-admin.select name="status" label="Status" :options="['unread' => 'Unread', 'read' => 'Read', 'replied' => 'Replied', 'archived' => 'Archived']" :selected="$message->status" />
                        <div class="md:col-span-2">
                            <x-admin.textarea name="admin_notes" label="Catatan Admin" :value="$message->admin_notes" />
                        </div>
                        <div>
                            <button type="submit" class="rounded-lg bg-primary-container px-space-xl py-space-sm font-label-md text-label-md font-bold uppercase text-on-primary">Simpan</button>
                        </div>
                    </form>
                </details>
            </div>
        @empty
            <p class="font-body-md text-body-md text-on-surface-variant">Belum ada pesan masuk.</p>
        @endforelse
    </div>
@endsection
