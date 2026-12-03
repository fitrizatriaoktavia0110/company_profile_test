@extends('layouts.app')

@section('title', $page->meta_title ?? 'Tentang Kami | PT. Durio Indigo')
@if ($page?->meta_description || $siteSettings->site_description)
    @section('meta_description', $page?->meta_description ?? $siteSettings->site_description)
@endif

@section('content')
@php
    $aboutSections = ($page?->sections ?? collect())
        ->whereIn('section_key', ['visi-misi', 'culture', 'csr', 'cta'])
        ->where('is_active', true)
        ->sortBy('sort_order');
@endphp
<main class="w-full pt-[72px] bg-surface min-h-[calc(100vh-72px)]">
      <div class="flex flex-col w-full">
        <!-- 1. PAGE HEADER -->
        <section class="relative w-full bg-primary-container overflow-hidden min-h-[320px] flex items-center" data-section="hero" data-layout="{{ $hero?->extra_data['layout_variant'] ?? 'default' }}">
          <!-- Grayscale Background Photo with Gradient Mask -->
          <div class="absolute inset-0 z-0">
            <x-media :page="$page" k="about.header.photo" alt="Overhead grayscale monochrome photo of corporate office workspace" class="w-full h-full object-cover filter grayscale contrast-125 opacity-25" src="{{ asset('assets/images/workspace-home-about.jpg') }}" />
            <div class="absolute inset-0 bg-linear-to-r from-primary-container via-primary-container/90 to-transparent"></div>
          </div>
          <!-- Slicing Diagonal Chevron Accent (Right Side) -->
          <div class="absolute top-0 right-0 h-full w-[38%] bg-secondary-container hidden md:block z-10 opacity-95" style="clip-path: polygon(32% 0, 100% 0, 100% 100%, 0% 100%);">
            <div class="w-full h-full relative overflow-hidden flex items-end justify-end p-space-xl">
              <span class="font-display-xl text-display-xl text-primary font-black opacity-10 select-none tracking-tighter"> EST. 2010 </span>
            </div>
          </div>
          <!-- Breadcrumb & Header Content -->
          <div class="relative z-20 max-w-[1440px] w-full mx-auto px-margin py-space-xl">
            <nav class="flex items-center gap-space-xs font-label-md text-label-md uppercase tracking-wider text-secondary-container mb-space-sm font-bold">
              <a class="hover:text-white transition-colors" href="{{ url('/') }}">Beranda</a>
              <span class="text-white/40">/</span>
              <span class="text-white">Tentang</span>
            </nav>
            <h1 class="font-display-xl text-display-xl text-on-primary font-extrabold tracking-tight" data-section-title>{{ $hero?->title ?? 'Tentang Kami' }}</h1>
            <div class="w-24 h-1.5 bg-secondary-container mt-space-sm rounded-pill"></div>
          </div>
        </section>
        <!-- 2. SEKSI PROFIL PERUSAHAAN -->
        <section class="w-full bg-surface py-space-2xl">
          <div class="max-w-[1440px] mx-auto px-margin">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter items-start">
              <!-- Kolom Kiri -->
              <div class="lg:col-span-5 flex flex-col pr-0 lg:pr-space-xl">
                <span class="font-category-eyebrow text-category-eyebrow uppercase text-secondary font-extrabold tracking-widest mb-space-xs"><x-etext :page="$page" k="about.eyebrow">PROFIL PERUSAHAAN</x-etext></span>
                <h2 class="font-headline-lg text-headline-lg text-primary font-bold tracking-tight mb-space-sm"><x-etext :page="$page" k="about.heading">Profil Perusahaan</x-etext></h2>
                <p class="font-headline-sm text-headline-sm text-on-surface-variant font-semibold mb-space-lg"><x-etext :page="$page" k="about.subheading">Sejak 20 Maret 2010 di Medan</x-etext></p>
                <div class="p-space-lg bg-surface-container-low rounded-xl">
                  <span class="font-label-sm text-label-sm uppercase tracking-widest text-primary font-extrabold block mb-space-xs"><x-etext :page="$page" k="about.coverage_title">Jangkauan Layanan Nasional</x-etext></span>
                  <p class="font-body-sm text-body-sm text-on-surface-variant"><x-etext :page="$page" k="about.coverage_list">Medan • Jakarta • Bandung • Yogyakarta • Kalimantan • Purbalingga • Jepara</x-etext></p>
                </div>
              </div>
              <!-- Kolom Kanan (Teks Otentik Brosur) -->
              <div class="lg:col-span-7 flex flex-col gap-space-md">
                <p class="font-body-lg text-body-lg text-on-surface leading-relaxed"><x-etext :page="$page" k="about.p1">Awal support di beberapa perusahaan yang bergerak di bidang perkebunan di wilayah Sumatera, karena kebutuhan semakin meningkat menjadi tantangan untuk PT. Durio Indigo memenuhi kebutuhan tersebut.</x-etext></p>
                <p class="font-body-md text-body-md text-on-surface-variant leading-relaxed"><x-etext :page="$page" k="about.p2">Dengan diresmikan PT. Durio Indigo pada tanggal 20 Maret 2010 di Medan, maka perusahaan ini semakin berkembang dengan meluncurkan berbagai produk aplikasi / program yang dikemas untuk berbagai kebutuhan industri, korporate, pendidikan, retail, edukasi dan pemerintahan.</x-etext></p>
                <p class="font-body-md text-body-md text-on-surface-variant leading-relaxed"><x-etext :page="$page" k="about.p3">Sekarang, PT. Durio Indigo meningkatkan layanannya di berbagai kota di Indonesia antara lain Jakarta, Bandung, Kalimantan, Yogyakarta, Purbalingga, Jepara, dan Medan karena kepercayaan pelanggan adalah kebanggaan kami.</x-etext></p>
                <!-- Deretan Tag Outline Bersih -->
                <div class="pt-space-md flex flex-wrap gap-space-xs">
                  <span class="px-space-md py-space-xs bg-surface-container text-primary font-label-md text-label-md rounded-xs"><x-etext :page="$page" k="about.tag.erp">ERP</x-etext></span>
                  <span class="px-space-md py-space-xs bg-surface-container text-primary font-label-md text-label-md rounded-xs"><x-etext :page="$page" k="about.tag.webapp">Web App</x-etext></span>
                  <span class="px-space-md py-space-xs bg-surface-container text-primary font-label-md text-label-md rounded-xs"><x-etext :page="$page" k="about.tag.mobileapp">Mobile App</x-etext></span>
                  <span class="px-space-md py-space-xs bg-surface-container text-primary font-label-md text-label-md rounded-xs"><x-etext :page="$page" k="about.tag.android">Android</x-etext></span>
                  <span class="px-space-md py-space-xs bg-surface-container text-primary font-label-md text-label-md rounded-xs"><x-etext :page="$page" k="about.tag.iphone">iPhone</x-etext></span>
                  <span class="px-space-md py-space-xs bg-surface-container text-primary font-label-md text-label-md rounded-xs"><x-etext :page="$page" k="about.tag.mysql">MySQL</x-etext></span>
                  <span class="px-space-md py-space-xs bg-surface-container text-primary font-label-md text-label-md rounded-xs"><x-etext :page="$page" k="about.tag.postgresql">PostgreSQL</x-etext></span>
                  <span class="px-space-md py-space-xs bg-surface-container text-primary font-label-md text-label-md rounded-xs"><x-etext :page="$page" k="about.tag.oracle">Oracle</x-etext></span>
                  <span class="px-space-md py-space-xs bg-surface-container text-primary font-label-md text-label-md rounded-xs"><x-etext :page="$page" k="about.tag.uiux">UI/UX</x-etext></span>
                  <span class="px-space-md py-space-xs bg-surface-container text-primary font-label-md text-label-md rounded-xs"><x-etext :page="$page" k="about.tag.laravel">Laravel</x-etext></span>
                </div>
              </div>
            </div>
          </div>
        </section>
        @foreach ($aboutSections as $section)
            @include('public.partials.about-'.$section->section_key)
        @endforeach
      </div>
    </main>
@endsection
