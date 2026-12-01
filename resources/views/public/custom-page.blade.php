@extends('layouts.app')

@section('title', $page->meta_title ?: $page->title.' | '.($siteSettings->site_name ?: 'PT. Durio Indigo'))
@if ($page->meta_description)
    @section('meta_description', $page->meta_description)
@endif

@section('content')
    {{-- Halaman dinamis dari tabel pages; tiap section dirender sebagai blok kartu. --}}
    <section class="w-full bg-primary-container text-on-primary pt-[132px] pb-space-2xl px-margin">
        <div class="max-w-[1440px] mx-auto">
            <div class="w-12 h-1 bg-secondary-container mb-space-md"></div>
            <h1 class="font-headline-lg text-headline-lg font-extrabold tracking-tight">{{ $page->title }}</h1>
            @if ($page->meta_description)
                <p class="mt-space-md max-w-2xl font-body-md text-body-md text-surface-container-high">{{ $page->meta_description }}</p>
            @endif
            @if ($page->banner_image)
                <img alt="{{ $page->title }}" class="mt-space-lg w-full max-w-3xl rounded-lg object-cover" src="{{ asset('storage/'.$page->banner_image) }}">
            @endif
        </div>
    </section>

    <section class="w-full py-space-2xl bg-surface px-margin">
        <div class="max-w-[1440px] mx-auto flex flex-col gap-gutter">
            @forelse ($sections as $section)
                <article class="bg-surface-container-lowest border border-outline-variant/40 rounded-xl p-space-xl">
                    @if ($section->section_key && $section->section_key !== 'hero')
                        <p class="font-category-eyebrow text-category-eyebrow uppercase text-secondary-container mb-space-xs">{{ $section->section_key }}</p>
                    @endif
                    @if ($section->title)
                        <h2 class="font-headline-md text-headline-md font-bold text-primary mb-space-sm">{{ $section->title }}</h2>
                    @endif
                    @if ($section->subtitle)
                        <p class="font-body-md text-body-md text-on-surface-variant mb-space-md">{{ $section->subtitle }}</p>
                    @endif
                    @if ($section->content)
                        <div class="font-body-md text-body-md text-on-surface-variant leading-relaxed">{!! nl2br(e($section->content)) !!}</div>
                    @endif
                    @if ($section->media_url)
                        <img alt="{{ $section->title ?: $page->title }}" class="mt-space-lg w-full max-w-3xl rounded-lg object-cover" src="{{ asset('storage/'.$section->media_url) }}">
                    @endif
                    @if ($section->button_text && $section->button_url)
                        <a class="mt-space-lg inline-flex items-center justify-center px-space-lg py-space-sm bg-secondary-container text-primary-container font-label-md text-label-md font-bold uppercase rounded-lg" href="{{ url($section->button_url) }}">{{ $section->button_text }}</a>
                    @endif
                </article>
            @empty
                <p class="font-body-md text-body-md text-on-surface-variant">Belum ada konten untuk halaman ini.</p>
            @endforelse
        </div>
    </section>
@endsection
