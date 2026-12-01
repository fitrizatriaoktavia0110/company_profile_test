@extends('layouts.admin')

@section('title', 'Edit Section')
@section('heading', 'Edit Section: '.$section->section_key)

@section('content')
    <form method="POST" action="{{ route('admin.pages.sections.update', [$page, $section]) }}" enctype="multipart/form-data" class="rounded-2xl bg-surface-container-lowest p-space-xl shadow-xs grid grid-cols-1 md:grid-cols-2 gap-space-md">
        @csrf
        @method('PUT')
        @include('admin.pages._section-fields')
        <div class="md:col-span-2 flex items-center gap-space-md">
            <button type="submit" class="rounded-lg bg-primary-container px-space-xl py-space-sm font-label-md text-label-md font-bold uppercase text-on-primary">Simpan Section</button>
            <a href="{{ route('admin.pages.edit', $page) }}" class="font-label-sm text-label-sm font-bold text-primary underline">Kembali</a>
        </div>
    </form>
@endsection
