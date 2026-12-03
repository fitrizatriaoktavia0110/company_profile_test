@extends('layouts.app')

@section('title', $page->meta_title ?? 'Layanan Kami | PT. Durio Indigo')
@if ($page?->meta_description || $siteSettings->site_description)
    @section('meta_description', $page?->meta_description ?? $siteSettings->site_description)
@endif

@section('content')
@php $cta = $page?->sections->keyBy('section_key')['cta'] ?? null; @endphp
<main class="w-full pt-[72px] bg-surface min-h-[calc(100vh-72px)]">
      <div class="flex flex-col w-full">
        <!-- 1. PAGE HEADER DENGAN CHEVRON CUT KUNING -->
        <section class="relative w-full bg-primary-container text-on-primary overflow-hidden" data-section="hero" data-layout="{{ $hero?->extra_data['layout_variant'] ?? 'default' }}">
          <!-- Diagonal Chevron Accent Pattern (Right side) -->
          <div class="absolute -right-20 top-0 bottom-0 w-80 lg:w-[480px] bg-secondary-container pointer-events-none transform -skew-x-12 translate-x-12 z-0 opacity-95"></div>
          <div class="absolute -right-8 top-0 bottom-0 w-24 pointer-events-none transform -skew-x-12 translate-x-6 z-0"></div>
          <div class="relative z-10 max-w-[1440px] mx-auto px-margin py-space-2xl">
            <!-- Breadcrumb -->
            <nav class="flex items-center gap-space-xs font-label-md text-label-md text-surface-container-high mb-space-md">
              <a class="hover:text-secondary-container transition-colors" href="{{ url('/') }}">Beranda</a>
              <span class="material-symbols-outlined text-[16px] text-surface-container-high/60">chevron_right</span>
              <span class="text-secondary-container font-bold">{{ $hero?->title ?? 'Layanan Kami' }}</span>
            </nav>
            <!-- Main Title -->
            <h1 class="font-display-xl text-display-xl text-on-primary tracking-tight max-w-3xl mb-space-sm" data-section-title>{{ $hero?->title ?? 'Our Services / Layanan Kami' }}</h1>
            <!-- Short Accent Bar -->
            <div class="w-20 h-1.5 bg-secondary-container rounded-pill mb-space-lg"></div>
            <!-- Authentic Brochure Lead Paragraph -->
            <p class="font-body-lg text-body-lg text-surface-container-high max-w-3xl leading-relaxed" data-section-subtitle>{{ $hero?->subtitle ?? 'PT. Durio Indigo ada dua tipe services, yaitu service produk yang telah kami buat (Simply Information Plantation, Sekolahku, Addku, dll) serta produk custom sesuai dengan pesanan Anda (Absensi, Smartcity, dll).' }}</p>
          </div>
        </section>
        <!-- 2. ENAM BLOK LAYANAN UTAMA (GRID 2x3) -->
        <section class="w-full bg-surface py-space-2xl">
          <div class="max-w-[1440px] mx-auto px-margin">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-space-xl">
              @foreach ($services as $service)
                @php $icon = $service->icon ?: 'widgets'; @endphp
                <div class="group bg-surface-container-lowest rounded-xl p-space-xl shadow-xs hover:shadow-xl transition-all duration-300 flex flex-col md:flex-row items-start gap-space-lg">
                  <div class="w-28 h-28 shrink-0 rounded-lg bg-surface-container-low flex items-center justify-center p-space-sm text-primary-container">
                    <x-icon :name="$icon" class="h-16 w-16" />
                  </div>
                  <div class="flex-1">
                    <div class="flex items-center gap-space-xs mb-space-xs">
                      <span class="font-category-eyebrow text-category-eyebrow text-secondary-container bg-primary-container px-2 py-0.5 rounded-xs">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                      <h2 class="font-headline-md text-headline-md text-primary">{{ $service->title }}</h2>
                    </div>
                    <p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">{{ $service->description ?: $service->short_description }}</p>
                  </div>
                </div>
              @endforeach
            </div>
          </div>
        </section>
        <!-- 3. BANNER CTA DENGAN AKSEN CHEVRON KUNING MIRING -->
        <section class="w-full pb-space-2xl bg-surface">
          <div class="max-w-[1440px] mx-auto px-margin">
            @if (!$cta || $cta->is_active)
            <div class="relative w-full bg-primary-container text-on-primary rounded-xl overflow-hidden shadow-xl" data-section="cta" data-layout="{{ $cta->extra_data['layout_variant'] ?? 'default' }}">
              <!-- Slanted Yellow Chevron Cut on Right -->
              <div class="absolute right-0 top-0 bottom-0 w-72 lg:w-96 bg-secondary-container pointer-events-none transform -skew-x-12 translate-x-16 z-0"></div>
              <div class="absolute right-36 top-0 bottom-0 w-16 bg-surface-container-lowest/10 pointer-events-none transform -skew-x-12 translate-x-8 z-0"></div>
              <div class="relative z-10 px-space-xl py-space-2xl flex flex-col lg:flex-row items-start lg:items-center justify-between gap-space-xl ve-row">
                <div class="max-w-2xl">
                  <h2 class="font-headline-lg text-headline-lg text-on-primary tracking-tight mb-space-sm" data-section-title>{{ $cta?->title ?: 'Butuh Solusi Khusus Sesuai Alur Bisnis Anda?' }}</h2>
                  <p class="font-body-lg text-body-lg text-surface-container-high leading-relaxed" data-section-subtitle>{{ $cta?->subtitle ?: 'Kami siap mendiskusikan kebutuhan arsitektur dan rancang bangun sistem bersama tim konsultan kami.' }}</p>
                </div>
                <!-- Solid Yellow CTA Button with Navy Text -->
                <div class="shrink-0">
                  <a class="inline-flex items-center justify-center px-space-xl py-space-md bg-secondary-container hover:bg-secondary-fixed-dim text-primary-container font-label-md text-label-md font-bold uppercase rounded-lg shadow-[0px_4px_0px_#C9A100] transition-all transform hover:-translate-y-0.5" href="{{ url($cta?->button_url ?: '/kontak') }}" data-section-button>
                    {{ $cta?->button_text ?: 'Hubungi Kami' }}
                    <span class="material-symbols-outlined ml-space-xs text-[20px]">arrow_forward</span>
                  </a>
                </div>
              </div>
            </div>
            @endif
          </div>
        </section>
      </div>
    </main>
@endsection
