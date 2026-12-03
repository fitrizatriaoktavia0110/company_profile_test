@extends('layouts.app')

@section('title', $page->meta_title ?? 'Beranda | PT. Durio Indigo')
@if ($page?->meta_description || $siteSettings->site_description)
    @section('meta_description', $page?->meta_description ?? $siteSettings->site_description)
@endif

@section('content')
@php $cta = $page?->sections->keyBy('section_key')['cta'] ?? null; @endphp
<main class="w-full pt-[72px] bg-surface min-h-[calc(100vh-72px)]">
      <div class="flex flex-col w-full">
        <!-- ==================== 1. HERO SECTION (COVER BROSUR EXACT) ==================== -->
        <section class="relative w-full h-[680px] bg-primary overflow-hidden flex flex-col justify-between" data-section="hero" data-layout="{{ $hero?->extra_data['layout_variant'] ?? 'default' }}">
          <!-- Top Image Container with High Contrast Grayscale -->
          <div class="relative w-full h-[380px] overflow-hidden">
            <x-media :page="$page" k="home.hero.photo" alt="Overhead grayscale monochrome photo of modern workspace desk with laptop, glasses, and mouse" class="w-full h-full object-cover filter grayscale contrast-125 brightness-90" src="{{ asset('assets/images/workspace-home-about.jpg') }}" />
            <div class="absolute inset-0 bg-primary/20 mix-blend-multiply"></div>
          </div>
          <!-- Solid Chevron V Divider (#EFD071) cutting dynamically between photo & navy -->
          <div class="absolute top-[260px] left-0 right-0 w-full h-[150px] pointer-events-none z-10" style="filter: drop-shadow(0px 8px 16px rgba(44, 51, 100, 0.20));">
            <div class="w-full h-full bg-secondary-container" style="clip-path: polygon(0 0, 52% 85%, 100% 12%, 100% 100%, 0 100%);"></div>
          </div>
          <!-- Solid Navy Bottom Container with Content (Clear from yellow cut) -->
          <div class="relative z-20 w-full bg-primary-container pt-6 pb-12 mt-auto">
            <div class="max-w-[1440px] mx-auto px-margin flex flex-col lg:flex-row items-center justify-between gap-space-lg">
              <!-- Left Content Area -->
              <div class="flex flex-col max-w-2xl text-on-primary">
                <div class="mb-space-xs">
                  <span class="font-normal text-on-primary/90 text-headline-sm uppercase tracking-wide">Company </span>
                  <span class="font-extrabold text-secondary-container text-headline-sm uppercase tracking-wide">Profile</span>
                </div>
                <h1 class="font-display-xl text-display-xl text-on-primary leading-tight font-extrabold mt-1 mb-space-sm" data-section-title>{{ $hero?->title ?? 'Take your business to the next level.' }}</h1>
                <!-- Thin Accent Line -->
                <div class="w-24 h-1 bg-secondary-container mb-space-md"></div>
                <p class="font-body-lg text-body-lg text-surface-container-high leading-relaxed mb-space-xl max-w-xl" data-section-subtitle>{{ $hero?->subtitle ?? 'Kami membangun ERP, aplikasi web, dan aplikasi mobile untuk perkebunan, pendidikan, pemerintahan, dan bisnis.' }}</p>
                <!-- Buttons Row -->
              </div>
              <!-- Right Logo Showcase: Crisp & Clean Brand Mark -->
              <div class="flex items-center justify-center lg:justify-end w-full lg:w-auto pr-4">
                <div class="bg-surface-container-lowest p-6 rounded-2xl shadow-2xl flex items-center justify-center w-auto border-4 border-secondary-container/20">
                  <x-media :page="$page" k="home.logo" alt="Official Logo PT Durio Indigo" class="h-20 w-auto object-contain max-w-[320px]" src="{{ asset('assets/images/durioLogo.png') }}" />
                </div>
              </div>
            </div>
          </div>
        </section>
        <!-- ==================== 2. SEKSI TENTANG ("WE CARE ABOUT YOUR HAPPINESS") ==================== -->
        <section class="w-full bg-surface-container-lowest py-space-2xl">
          <div class="max-w-[1440px] mx-auto px-margin">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-space-2xl items-center">
              <!-- Left: Candid Team Image Composition with Diagonal Yellow Chevron -->
              <div class="lg:col-span-6 relative">
                <div class="relative w-full h-[460px] rounded-xl overflow-hidden shadow-xl bg-surface-container">
                  <x-media :page="$page" k="home.team.photo" alt="Candid overhead team looking at screens" class="w-full h-full object-cover filter grayscale" src="{{ asset('assets/images/team-home.jpg') }}" />
                  <!-- Angled Yellow Accent Strip with Bold Motto -->
                  <div class="absolute -bottom-2 -left-2 right-0 bg-secondary-container py-4 px-8 text-primary shadow-lg transform -rotate-2" style="clip-path: polygon(0 0, 100% 12%, 100% 100%, 0 100%);">
                    <span class="font-headline-sm text-headline-sm font-extrabold uppercase tracking-tight block text-primary"><x-etext :page="$page" k="home.motto">We care about your happiness!</x-etext></span>
                  </div>
                </div>
              </div>
              <!-- Right: Narrative Content -->
              <div class="lg:col-span-6 flex flex-col justify-center">
                <span class="font-category-eyebrow text-category-eyebrow text-primary uppercase tracking-widest mb-space-xs block font-extrabold"><x-etext :page="$page" k="home.about.eyebrow">01 — TENTANG KAMI</x-etext></span>
                <h2 class="font-headline-lg text-headline-lg text-primary font-bold mb-space-xs"><x-etext :page="$page" k="home.about.heading">We care about your happiness!</x-etext></h2>
                <div class="w-20 h-1 bg-secondary-container mb-space-lg"></div>
                <div class="space-y-space-md text-on-surface-variant font-body-md text-body-md leading-relaxed">
                  <p><x-etext :page="$page" k="home.about.p1">Awal support di beberapa perusahaan yang bergerak di bidang perkebunan di wilayah Sumatera, karena kebutuhan semakin meningkat menjadi tantangan untuk PT. Durio Indigo memenuhi kebutuhan tersebut.</x-etext></p>
                  <p><x-etext :page="$page" k="home.about.p2">Dengan diresmikan PT. Durio Indigo pada tanggal 20 Maret 2010 di Medan, maka perusahaan ini semakin berkembang dengan meluncurkan berbagai produk aplikasi / program yang dikemas untuk berbagai kebutuhan industri, korporate, pendidikan, retail, edukasi dan pemerintahan.</x-etext></p>
                  <p><x-etext :page="$page" k="home.about.p3">Sekarang, PT. Durio Indigo meningkatkan layanannya di berbagai kota di Indonesia antara lain Jakarta, Bandung, Kalimantan, Yogyakarta, Purbalingga, Jepara, dan Medan.</x-etext></p>
                </div>
                <div class="mt-space-lg">
                  <a class="inline-flex items-center gap-space-xs font-label-md text-label-md font-bold text-primary hover:text-secondary-fixed-dim transition-colors group" href="{{ url('/tentang') }}">
                    <span>Selengkapnya</span>
                    <span class="material-symbols-outlined transition-transform group-hover:translate-x-1">arrow_forward</span>
                  </a>
                </div>
              </div>
            </div>
          </div>
        </section>
        <!-- ==================== 3. SEKSI LAYANAN KAMI ==================== -->
        <section class="w-full bg-[#F2F4FA] py-space-2xl">
          <div class="max-w-[1440px] mx-auto px-margin">
            <!-- Section Header -->
            <div class="flex flex-col mb-space-xl">
              <span class="font-category-eyebrow text-category-eyebrow text-primary uppercase tracking-widest mb-space-xs font-extrabold"><x-etext :page="$page" k="home.services.eyebrow">02 — LAYANAN</x-etext></span>
              <h2 class="font-headline-lg text-headline-lg text-primary font-bold mb-space-xs"><x-etext :page="$page" k="home.services.heading">Layanan Kami</x-etext></h2>
              <div class="w-16 h-1 bg-secondary-container"></div>
            </div>
            <!-- 3x2 Grid of Cards with Bold Flat Illustration Icons -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-space-lg">
              @foreach ($services as $service)
                @php $icon = $service->icon ?: 'widgets'; @endphp
                <div class="bg-white p-space-xl rounded-lg shadow-xs hover:shadow-md transition-shadow flex flex-col justify-start">
                  <div class="w-16 h-16 rounded-xl bg-surface-container-high flex items-center justify-center mb-space-md text-primary-container">
                    <x-icon :name="$icon" class="h-10 w-10" />
                  </div>
                  <h3 class="font-headline-sm text-headline-sm font-bold text-primary mb-space-xs" data-e="service:{{ $service->id }}:title">{{ $service->title }}</h3>
                  <p class="font-body-md text-body-md text-on-surface-variant leading-relaxed" data-e="service:{{ $service->id }}:short_description">{{ $service->short_description }}</p>
                </div>
              @endforeach
            </div>
          </div>
        </section>
        <!-- ==================== 4. SEKSI PRODUK UNGGULAN (SIMPLY INFORMATION PLANTATION - SIP) ==================== -->
        <section class="w-full bg-[#262C4A] text-white py-space-2xl overflow-hidden relative">
          <div class="max-w-[1440px] mx-auto px-margin">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-space-2xl items-center">
              <!-- Left: Product Identity & 9 Authentic Modules -->
              <div class="lg:col-span-6 flex flex-col">
                <!-- SIP Product Logo Emblem -->
                <div class="flex items-center gap-space-md mb-space-md">
                  <div class="w-14 h-14 rounded-xl bg-surface-container-highest/10 flex items-center justify-center p-2">
                    <svg class="w-full h-full" fill="none" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg">
                      <path d="M12 28C7.58172 28 4 24.4183 4 20C4 16.0396 6.8778 12.7508 10.6698 12.1102C12.0157 7.42621 16.3533 4 21.5 4C27.8513 4 33 9.14873 33 15.5C33 16.1437 32.9472 16.7749 32.8457 17.389C35.2638 18.7291 36.875 21.3216 36.875 24.3C36.875 28.5526 33.4276 32 29.175 32H12" fill="#4E8F66"></path>
                      <path d="M18 16L24 24M24 16L18 24" stroke="#7CC4E6" stroke-linecap="round" stroke-width="3"></path>
                    </svg>
                  </div>
                  <div>
                    <span class="font-category-eyebrow text-category-eyebrow text-secondary-container uppercase tracking-widest block font-extrabold"><x-etext :page="$page" k="home.sip.eyebrow">PRODUK UNGGULAN</x-etext></span>
                    <span class="font-body-sm text-body-sm text-surface-variant font-medium"><x-etext :page="$page" k="home.sip.prodtype">Enterprise Resource Planning</x-etext></span>
                  </div>
                </div>
                <h2 class="font-headline-lg text-headline-lg font-bold text-white mb-space-xs"><x-etext :page="$page" k="home.sip.heading">Simply Information Plantation (SIP)</x-etext></h2>
                <p class="font-headline-sm text-headline-sm text-[#7CC4E6] font-semibold mb-space-sm"><x-etext :page="$page" k="home.sip.tagline">Sistem Manajemen Perusahaan Kelapa Sawit</x-etext></p>
                <p class="font-body-md text-body-md text-surface-container-high leading-relaxed mb-space-lg"><x-etext :page="$page" k="home.sip.desc">Solusi ERP komprehensif teruji untuk perusahaan perkebunan dan pabrik kelapa sawit (PKS) di seluruh Indonesia.</x-etext></p>
                <!-- 9 Authentic Modules Grid (2 Columns, strictly genuine modules) -->
                <div class="grid grid-cols-2 gap-y-3 gap-x-6 mb-space-xl">
                  <div class="flex items-center gap-space-sm">
                    <span class="material-symbols-outlined text-[#4E8F66] text-[20px]" style="font-variation-settings: 'FILL' 1;">check_circle</span>
                    <span class="font-body-md text-body-md text-white font-medium"><x-etext :page="$page" k="home.sip.m1">Produksi Kebun</x-etext></span>
                  </div>
                  <div class="flex items-center gap-space-sm">
                    <span class="material-symbols-outlined text-[#4E8F66] text-[20px]" style="font-variation-settings: 'FILL' 1;">check_circle</span>
                    <span class="font-body-md text-body-md text-white font-medium"><x-etext :page="$page" k="home.sip.m2">Produksi PMKS</x-etext></span>
                  </div>
                  <div class="flex items-center gap-space-sm">
                    <span class="material-symbols-outlined text-[#4E8F66] text-[20px]" style="font-variation-settings: 'FILL' 1;">check_circle</span>
                    <span class="font-body-md text-body-md text-white font-medium"><x-etext :page="$page" k="home.sip.m3">Keuangan</x-etext></span>
                  </div>
                  <div class="flex items-center gap-space-sm">
                    <span class="material-symbols-outlined text-[#4E8F66] text-[20px]" style="font-variation-settings: 'FILL' 1;">check_circle</span>
                    <span class="font-body-md text-body-md text-white font-medium"><x-etext :page="$page" k="home.sip.m4">Procurement</x-etext></span>
                  </div>
                  <div class="flex items-center gap-space-sm">
                    <span class="material-symbols-outlined text-[#4E8F66] text-[20px]" style="font-variation-settings: 'FILL' 1;">check_circle</span>
                    <span class="font-body-md text-body-md text-white font-medium"><x-etext :page="$page" k="home.sip.m5">Warehouse</x-etext></span>
                  </div>
                  <div class="flex items-center gap-space-sm">
                    <span class="material-symbols-outlined text-[#4E8F66] text-[20px]" style="font-variation-settings: 'FILL' 1;">check_circle</span>
                    <span class="font-body-md text-body-md text-white font-medium"><x-etext :page="$page" k="home.sip.m6">Transport</x-etext></span>
                  </div>
                  <div class="flex items-center gap-space-sm">
                    <span class="material-symbols-outlined text-[#4E8F66] text-[20px]" style="font-variation-settings: 'FILL' 1;">check_circle</span>
                    <span class="font-body-md text-body-md text-white font-medium"><x-etext :page="$page" k="home.sip.m7">HRD</x-etext></span>
                  </div>
                  <div class="flex items-center gap-space-sm">
                    <span class="material-symbols-outlined text-[#4E8F66] text-[20px]" style="font-variation-settings: 'FILL' 1;">check_circle</span>
                    <span class="font-body-md text-body-md text-white font-medium"><x-etext :page="$page" k="home.sip.m8">Budgeting</x-etext></span>
                  </div>
                  <div class="flex items-center gap-space-sm">
                    <span class="material-symbols-outlined text-[#4E8F66] text-[20px]" style="font-variation-settings: 'FILL' 1;">check_circle</span>
                    <span class="font-body-md text-body-md text-white font-medium"><x-etext :page="$page" k="home.sip.m9">Labor Payroll</x-etext></span>
                  </div>
                </div>
                <div>
                  <a class="inline-flex items-center justify-center px-space-xl py-space-sm bg-[#4E8F66] hover:bg-[#42795A] text-white font-label-md text-label-md font-bold uppercase rounded-lg shadow-lg transition-all" href="{{ url('/portofolio') }}">Lihat Semua Produk</a>
                </div>
              </div>
              <!-- Right: Unified SIP Dashboard (bisa diganti gambar dari Visual Editor) -->
              <div class="lg:col-span-6 relative flex items-center justify-center lg:justify-end">
                @php $sipVisual = $page ? \App\Models\PageMedia::for($page->id, 'home.sip.visual') : null; @endphp
                @if ($sipVisual)
                  <img
                    src="{{ route('media.show', ['page' => $page->id, 'key' => 'home.sip.visual']) }}?v={{ $sipVisual->updated_at->timestamp }}"
                    alt="Visualisasi dashboard SIP"
                    class="w-full max-w-[600px] rounded-2xl shadow-2xl"
                    data-media-target="media:{{ $page->id }}:home.sip.visual"
                  >
                @else
                <div class="relative w-full max-w-[600px]" @if ($page) data-media-target="media:{{ $page->id }}:home.sip.visual" @endif>
                  <div class="absolute inset-8 bg-[#7CC4E6]/15 blur-3xl rounded-full" aria-hidden="true"></div>
                  <div class="relative rounded-2xl border border-white/15 bg-[#202641] p-2 shadow-[0_28px_80px_-28px_rgba(0,0,0,0.75)]">
                    <div class="overflow-hidden rounded-xl border border-white/10 bg-[#2A3055]">
                      <div class="flex items-center justify-between gap-3 px-4 py-3 bg-primary-container border-b border-white/10">
                        <div class="flex items-center gap-2 shrink-0" aria-hidden="true">
                          <span class="w-2.5 h-2.5 rounded-full bg-[#E77575]"></span>
                          <span class="w-2.5 h-2.5 rounded-full bg-secondary-container"></span>
                          <span class="w-2.5 h-2.5 rounded-full bg-[#76B98A]"></span>
                        </div>
                        <span class="min-w-0 flex-1 truncate text-center font-label-sm text-[10px] sm:text-label-sm font-bold tracking-wide text-white/75">SIP — REKAP HARIAN KEBUN</span>
                        <span class="flex items-center gap-1.5 shrink-0 text-[9px] font-bold uppercase tracking-wider text-[#9CC3A8]"><span class="w-1.5 h-1.5 rounded-full bg-[#76B98A]"></span>Live</span>
                      </div>
                      <div class="grid grid-cols-[52px_minmax(0,1fr)] sm:grid-cols-[132px_minmax(0,1fr)]">
                        <aside class="flex flex-col items-center sm:items-stretch gap-2 px-2 sm:px-3 py-4 bg-[#242B4C] border-r border-white/10">
                          <div class="flex items-center justify-center sm:justify-start gap-2 h-9 mb-2 px-1">
                            <span class="flex w-8 h-8 shrink-0 items-center justify-center rounded-lg bg-[#4E8F66] font-label-sm text-label-sm text-white">S</span>
                            <span class="hidden sm:block font-label-sm text-label-sm text-white">SIP</span>
                          </div>
                          <div class="flex items-center justify-center sm:justify-start gap-2 rounded-lg bg-[#7CC4E6]/15 px-2 py-2.5 text-[#7CC4E6]">
                            <span class="material-symbols-outlined text-[18px]">dashboard</span>
                            <span class="hidden sm:block text-[11px] font-semibold">Dashboard</span>
                          </div>
                          <div class="flex items-center justify-center sm:justify-start gap-2 px-2 py-2.5 text-white/45">
                            <span class="material-symbols-outlined text-[18px]">potted_plant</span>
                            <span class="hidden sm:block text-[11px] font-medium">Kebun</span>
                          </div>
                          <div class="flex items-center justify-center sm:justify-start gap-2 px-2 py-2.5 text-white/45">
                            <span class="material-symbols-outlined text-[18px]">factory</span>
                            <span class="hidden sm:block text-[11px] font-medium">Pabrik</span>
                          </div>
                          <div class="flex items-center justify-center sm:justify-start gap-2 px-2 py-2.5 text-white/45">
                            <span class="material-symbols-outlined text-[18px]">local_shipping</span>
                            <span class="hidden sm:block text-[11px] font-medium">Armada</span>
                          </div>
                        </aside>
                        <div class="min-w-0 p-3 sm:p-4 flex flex-col gap-3">
                          <div class="flex items-center justify-between gap-2">
                            <div>
                              <p class="text-[9px] uppercase tracking-[0.14em] text-white/40">Operasional kebun</p>
                              <p class="text-[12px] sm:text-[14px] font-bold text-white">Ringkasan Harian</p>
                            </div>
                            <span class="rounded-full border border-white/10 bg-white/5 px-2.5 py-1 text-[9px] font-semibold text-white/60">Hari ini</span>
                          </div>
                          <div class="rounded-xl border border-white/10 bg-primary-container/60 p-3">
                            <div class="flex items-center justify-between gap-2">
                              <span class="text-[10px] sm:text-[11px] font-bold text-white/75">Trend Panen TBS</span>
                              <span class="text-[9px] sm:text-[10px] text-[#9CC3A8] font-bold">Blok A–D</span>
                            </div>
                            <svg class="w-full h-20 mt-2" fill="none" viewBox="0 0 320 80" preserveAspectRatio="none" role="img" aria-label="Grafik tren panen tandan buah segar">
                              <defs>
                                <linearGradient id="sip-chart-fill" x1="0" y1="0" x2="0" y2="1">
                                  <stop offset="0%" stop-color="#7CC4E6" stop-opacity="0.3"></stop>
                                  <stop offset="100%" stop-color="#7CC4E6" stop-opacity="0"></stop>
                                </linearGradient>
                              </defs>
                              <path d="M0 64 C35 62 42 27 78 35 S125 65 158 43 S204 14 236 31 S281 65 320 16 L320 80 L0 80 Z" fill="url(#sip-chart-fill)"></path>
                              <path d="M0 64 C35 62 42 27 78 35 S125 65 158 43 S204 14 236 31 S281 65 320 16" stroke="#7CC4E6" stroke-width="3" stroke-linecap="round"></path>
                              <circle cx="320" cy="16" r="4" fill="#7CC4E6"></circle>
                            </svg>
                          </div>
                          <div class="overflow-hidden rounded-xl border border-white/10 bg-white/[0.035] text-[9px] sm:text-[11px]">
                            <div class="grid grid-cols-4 gap-2 px-3 py-2.5 bg-white/[0.035] border-b border-white/10 font-bold text-white/45 uppercase tracking-wider">
                              <span>Divisi</span>
                              <span>Blok</span>
                              <span>Status</span>
                              <span class="text-right">Armada</span>
                            </div>
                            <div class="grid grid-cols-4 gap-2 px-3 py-3 border-b border-white/5 text-white/85">
                              <span>Divisi 1</span>
                              <span>B-12</span>
                              <span class="text-[#9CC3A8]">Selesai</span>
                              <span class="text-right">DT-04</span>
                            </div>
                            <div class="grid grid-cols-4 gap-2 px-3 py-3 border-b border-white/5 text-white/85">
                              <span>Divisi 2</span>
                              <span>C-08</span>
                              <span class="text-secondary-container">Proses</span>
                              <span class="text-right">DT-07</span>
                            </div>
                            <div class="grid grid-cols-4 gap-2 px-3 py-3 text-white/85">
                              <span>Divisi 3</span>
                              <span>A-04</span>
                              <span class="text-[#7CC4E6]">Angkut</span>
                              <span class="text-right">DT-02</span>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="flex items-center justify-between gap-3 px-4 py-2.5 bg-[#242B4C] border-t border-white/10 text-[9px] text-white/40">
                        <span>Simply Information Plantation</span>
                        <span class="flex items-center gap-1.5"><span class="w-1.5 h-1.5 rounded-full bg-[#4E8F66]"></span>Sistem terhubung</span>
                      </div>
                    </div>
                  </div>
                </div>
                @endif
              </div>
            </div>
          </div>
        </section>
        <!-- ==================== 5. BANNER CTA ==================== -->
        @if (!$cta || $cta->is_active)
        <section class="relative w-full bg-primary-container overflow-hidden py-space-xl" data-section="cta" data-layout="{{ $cta->extra_data['layout_variant'] ?? 'default' }}">
          <!-- Diagonal Yellow Chevron Cutting the Right Side (#EFD071) -->
          <div class="absolute top-0 right-0 bottom-0 w-1/3 bg-secondary-container hidden md:block" style="clip-path: polygon(30% 0, 100% 0, 100% 100%, 0% 100%);"></div>
          <div class="relative z-10 max-w-[1440px] mx-auto px-margin flex flex-col md:flex-row items-center justify-between gap-space-lg ve-row">
            <!-- Left: CTA Text -->
            <div class="flex flex-col">
              <h2 class="font-headline-lg text-headline-lg text-white font-extrabold tracking-tight" data-section-title>{{ $cta?->title ?: 'Punya ide aplikasi? Mari diskusikan.' }}</h2>
              <p class="font-body-md text-body-md text-surface-container-high mt-1" data-section-subtitle>{{ $cta?->subtitle ?: 'Konsultasikan blueprint kebutuhan transformasi teknologi perusahaan Anda bersama tim spesialis kami.' }}</p>
            </div>
            <!-- Right: Solid Yellow CTA Button with Navy Text -->
            <div class="shrink-0">
              <a class="inline-flex items-center justify-center px-space-2xl py-space-md bg-secondary-container hover:bg-secondary-fixed-dim text-primary-container font-label-md text-label-md font-extrabold uppercase rounded-lg shadow-[0px_4px_0px_#C9A100] transition-all transform hover:-translate-y-0.5" href="{{ url($cta?->button_url ?: '/kontak') }}" data-section-button>{{ $cta?->button_text ?: 'Hubungi Kami' }}</a>
            </div>
          </div>
        </section>
        @endif
      </div>
    </main>
@endsection