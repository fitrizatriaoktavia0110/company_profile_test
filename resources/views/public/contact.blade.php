@extends('layouts.app')

@section('title', $page->meta_title ?? 'Hubungi Kami | PT. Durio Indigo')
@if ($page?->meta_description || $siteSettings->site_description)
    @section('meta_description', $page?->meta_description ?? $siteSettings->site_description)
@endif

@section('content')
@php $yogya = $page?->sections->keyBy('section_key')['yogyakarta'] ?? null; @endphp
<main class="w-full pt-[72px] bg-surface min-h-[calc(100vh-72px)]">
      <div class="flex flex-col w-full">
        <!-- PITA 1: ATAS (HITAM / NAVY GELAP #0B0F14, TINGGI ~160px) -->
        <section class="w-full bg-tertiary text-on-tertiary flex items-center min-h-[160px] py-space-xl" data-section="hero" data-layout="{{ $hero?->extra_data['layout_variant'] ?? 'default' }}">
          <div class="max-w-[1440px] w-full mx-auto px-margin flex flex-col justify-center">
            <div class="flex flex-col items-start">
              <div class="relative inline-block pb-space-xs">
                <h1 class="font-display-xl text-display-xl uppercase tracking-tight text-on-tertiary leading-none font-extrabold" data-section-title>{{ $hero?->title ?? 'Contact Us' }}</h1>
                <div class="absolute left-0 bottom-0 w-36 h-[5px] bg-secondary-container rounded-pill"></div>
              </div>
              <p class="font-body-lg text-body-lg text-surface-container-high mt-space-sm max-w-3xl" data-section-subtitle>{{ $hero?->subtitle ?? 'Hubungi tim kami untuk konsultasi arsitektur sistem dan pengembangan perangkat lunak.' }}</p>
            </div>
          </div>
        </section>
        <!-- PITA 2: TENGAH (KUNING SOLID #F2C200 / secondary-container, PADDING SANGAT LEGA) -->
        <section class="w-full bg-secondary-container py-space-2xl text-primary-container shadow-xs">
          <div class="max-w-[1440px] w-full mx-auto px-margin">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter items-stretch">
              <!-- Kolom 1: Head Office (Medan) -->
              <div class="lg:col-span-4 bg-secondary-fixed-dim/20 rounded-xl p-space-xl flex flex-col justify-between backdrop-blur-xs">
                <div>
                  <div class="inline-block bg-tertiary text-secondary-container px-space-md py-1 rounded-xs font-category-eyebrow text-category-eyebrow tracking-widest uppercase mb-space-md shadow-xs"><x-etext :page="$page" k="kontak.head_office.badge">Head Office</x-etext></div>
                  <h2 class="font-headline-lg text-headline-lg font-bold text-primary-container mb-space-sm tracking-tight"><x-etext :page="$page" k="kontak.medan.title">Medan</x-etext></h2>
                  <div class="flex items-start gap-space-sm text-primary-container/90 mb-space-lg">
                    <span class="material-symbols-outlined text-primary-container shrink-0 mt-0.5">location_on</span>
                    <p class="font-body-md text-body-md leading-relaxed font-semibold"><x-etext :page="$page" k="kontak.medan.address">{!! nl2br(e($siteSettings->office_address ?: "Graha Mangatur II\nJl. Kapten Maulana Lubis No. 9\nMedan, Sumatera Utara")) !!}</x-etext></p>
                  </div>
                </div>
                <div class="pt-space-md flex flex-col gap-space-sm">
                  <div class="flex items-center gap-space-sm text-primary-container">
                    <span class="material-symbols-outlined shrink-0 text-primary-container">call</span>
                    <span class="font-label-md text-label-md font-bold tracking-wide">{{ $siteSettings->contact_phone ?: '+6261 30002772' }}</span>
                  </div>
                  <div class="flex items-center gap-space-sm text-primary-container">
                    <span class="material-symbols-outlined shrink-0 text-primary-container">mail</span>
                    <span class="font-label-md text-label-md font-bold tracking-wide">{{ $siteSettings->contact_email ?: 'info@durioindigo.co.id' }}</span>
                  </div>
                </div>
              </div>
              <!-- Kolom 2: Sentra Rekayasa (Yogyakarta) -->
              @if (!$yogya || $yogya->is_active)
              <div class="lg:col-span-4 bg-secondary-fixed-dim/20 rounded-xl p-space-xl flex flex-col justify-between backdrop-blur-xs" data-section="yogyakarta" data-layout="{{ $yogya->extra_data['layout_variant'] ?? 'default' }}">
                <div>
                  <div class="inline-block bg-tertiary text-on-tertiary-container px-space-md py-1 rounded-xs font-category-eyebrow text-category-eyebrow tracking-widest uppercase mb-space-md shadow-xs" data-section-subtitle>{{ $yogya?->subtitle ?: 'Sentra Rekayasa' }}</div>
                  <h2 class="font-headline-lg text-headline-lg font-bold text-primary-container mb-space-sm tracking-tight" data-section-title>{{ $yogya?->title ?: 'Yogyakarta' }}</h2>
                  <div class="flex items-start gap-space-sm text-primary-container/90 mb-space-lg">
                    <span class="material-symbols-outlined text-primary-container shrink-0 mt-0.5">apartment</span>
                    <p class="font-body-md text-body-md leading-relaxed font-semibold whitespace-pre-line">{{ $yogya?->content ?: "Jl. Krangan No.44\nCokrodiningratan, Kec. Jetis\nKota Yogyakarta, Daerah Istimewa Yogyakarta 55233" }}</p>
                  </div>
                </div>
                <div class="pt-space-md flex flex-col gap-space-sm">
                  <div class="flex items-center gap-space-sm text-primary-container">
                    <span class="material-symbols-outlined shrink-0 text-primary-container">call</span>
                    <span class="font-label-md text-label-md font-bold tracking-wide">{{ $yogya->extra_data['phone'] ?? '0274 2800276' }}</span>
                  </div>
                </div>
              </div>
              @endif
              <!-- Kolom 3: Hubungi Langsung (Aksi) -->
              <div class="lg:col-span-4 bg-surface-container-lowest/90 rounded-xl p-space-xl flex flex-col justify-between shadow-md">
                <div>
                  <span class="font-category-eyebrow text-category-eyebrow text-on-surface-variant font-bold tracking-widest uppercase block mb-space-xs"><x-etext :page="$page" k="kontak.quick.eyebrow">Komunikasi Cepat</x-etext></span>
                  <h2 class="font-headline-md text-headline-md font-bold text-primary-container tracking-tight mb-space-md"><x-etext :page="$page" k="kontak.quick.title">Hubungi Langsung</x-etext></h2>
                  <p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed"><x-etext :page="$page" k="kontak.quick.text">Tim engineering dan konsultan solusi Durio Indigo siap berdiskusi langsung mengenai spesifikasi sistem Anda.</x-etext></p>
                </div>
                <div class="flex flex-col gap-space-md mt-space-xl">
                  <!-- Tombol WhatsApp: Solid Navy #1B2150 -->
                  <a class="w-full flex items-center justify-center gap-space-sm py-space-md px-space-lg bg-primary-container hover:bg-primary text-on-primary rounded-xs font-label-md text-label-md uppercase tracking-wider font-bold transition-all shadow-md hover:-translate-y-0.5" href="{{ $siteSettings->whatsapp_number ? 'https://wa.me/'.preg_replace('/\D+/', '', $siteSettings->whatsapp_number) : '#' }}">
                    <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24">
                      <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"></path>
                    </svg>
                    <span>Chat WhatsApp</span>
                  </a>
                  <!-- Tombol Email: Outline Navy tebal di atas latar kuning/transparan -->
                  <a class="w-full flex items-center justify-center gap-space-sm py-space-md px-space-lg bg-transparent text-primary-container rounded-xs font-label-md text-label-md uppercase tracking-wider font-bold transition-all shadow-xs hover:bg-secondary-container/20 ring-2 ring-primary-container" href="mailto:{{ $siteSettings->contact_email ?: 'info@durioindigo.co.id' }}">
                    <span class="material-symbols-outlined text-primary-container shrink-0">mail</span>
                    <span>Kirim Email</span>
                  </a>
                </div>
              </div>
            </div>
          </div>
        </section>
        <!-- FORMULIR KONTAK -->
        <section class="w-full bg-surface-container-low py-space-2xl">
          <div class="max-w-[1440px] w-full mx-auto px-margin">
            <div class="max-w-3xl mx-auto bg-surface-container-lowest rounded-2xl p-space-xl md:p-space-2xl shadow-md">
              <div class="mb-space-xl">
                <span class="font-category-eyebrow text-category-eyebrow text-primary font-bold uppercase tracking-widest block mb-space-xs"><x-etext :page="$page" k="kontak.form.eyebrow">Hubungi Kami</x-etext></span>
                <h2 class="font-headline-lg text-headline-lg text-primary font-bold"><x-etext :page="$page" k="kontak.form.title">Kirim Pesan</x-etext></h2>
              </div>
              @if (session('success'))
                <div class="mb-space-lg rounded-lg border border-green-600/30 bg-green-100 px-space-md py-space-sm font-body-md text-body-md text-green-800">{{ session('success') }}</div>
              @endif
              <form method="POST" action="{{ route('contact.store') }}" class="flex flex-col gap-space-lg">
                @csrf
                <div class="flex flex-col gap-space-xs">
                  <label class="font-label-md text-label-md font-bold text-primary" for="sender_name">Nama</label>
                  <input id="sender_name" name="sender_name" type="text" value="{{ old('sender_name') }}" placeholder="Masukkan nama Anda" class="w-full rounded-lg border border-outline/40 bg-surface-container-lowest px-space-md py-space-md font-body-md text-body-md text-on-surface outline-none focus:border-primary focus:ring-2 focus:ring-primary/10">
                  @error('sender_name')
                    <span class="font-label-sm text-label-sm" style="color: #B91C1C;">{{ $message }}</span>
                  @enderror
                </div>
                <div class="flex flex-col gap-space-xs">
                  <label class="font-label-md text-label-md font-bold text-primary" for="sender_email">Email</label>
                  <input id="sender_email" name="sender_email" type="email" value="{{ old('sender_email') }}" placeholder="Masukkan alamat email Anda" class="w-full rounded-lg border border-outline/40 bg-surface-container-lowest px-space-md py-space-md font-body-md text-body-md text-on-surface outline-none focus:border-primary focus:ring-2 focus:ring-primary/10">
                  @error('sender_email')
                    <span class="font-label-sm text-label-sm" style="color: #B91C1C;">{{ $message }}</span>
                  @enderror
                </div>
                <div class="flex flex-col gap-space-xs">
                  <label class="font-label-md text-label-md font-bold text-primary" for="message">Message</label>
                  <textarea id="message" name="message" rows="5" placeholder="Tuliskan pesan Anda" class="w-full resize-y rounded-lg border border-outline/40 bg-surface-container-lowest px-space-md py-space-md font-body-md text-body-md text-on-surface outline-none focus:border-primary focus:ring-2 focus:ring-primary/10">{{ old('message') }}</textarea>
                  @error('message')
                    <span class="font-label-sm text-label-sm" style="color: #B91C1C;">{{ $message }}</span>
                  @enderror
                </div>
                <button type="submit" class="w-full sm:w-fit inline-flex items-center justify-center px-space-xl py-space-md bg-primary-container hover:bg-primary text-on-primary font-label-md text-label-md font-bold uppercase tracking-wider rounded-lg transition-colors">
                  Kirim Pesan
                </button>
              </form>
            </div>
          </div>
        </section>
        <!-- LOKASI: PETA HEAD OFFICE (FULL-WIDTH) -->
        <section class="w-full bg-surface-container-lowest border-t border-outline-variant/40">
          <div class="max-w-[1440px] w-full mx-auto px-margin pt-space-2xl pb-space-lg flex flex-col md:flex-row md:items-end md:justify-between gap-space-md">
            <div>
              <span class="font-category-eyebrow text-category-eyebrow text-primary font-bold uppercase tracking-widest block mb-space-xs"><x-etext :page="$page" k="kontak.map.eyebrow">Lokasi Kami</x-etext></span>
              <h2 class="font-headline-lg text-headline-lg text-primary font-bold"><x-etext :page="$page" k="kontak.map.title">Kunjungi Kami</x-etext></h2>
              <p class="font-body-md text-body-md text-on-surface-variant mt-space-sm max-w-xl"><x-etext :page="$page" k="kontak.map.address">{{ str_replace(["\r\n", "\n", "\r"], ', ', $siteSettings->office_address ?: 'Graha Mangatur II, Jl. Kapten Maulana Lubis No. 9, Medan, Sumatera Utara') }}.</x-etext></p>
            </div>
            <a class="inline-flex items-center gap-space-xs px-space-lg py-space-sm ring-2 ring-primary-container text-primary-container hover:bg-secondary-container/20 font-label-md text-label-md font-bold uppercase rounded-lg transition-colors w-fit" href="https://maps.app.goo.gl/FrU1kbRVRHXLkge66" target="_blank" rel="noopener noreferrer">
              <span class="material-symbols-outlined text-[18px]">open_in_new</span>
              Buka di Google Maps
            </a>
          </div>
          <div class="max-w-[1440px] w-full mx-auto px-margin pb-space-2xl">
            <div class="w-full h-[320px] md:h-[440px] bg-surface-container rounded-xl overflow-hidden border border-outline-variant/40 shadow-sm">
              <iframe class="block w-full h-full border-0" src="{{ $siteSettings->google_maps_embed ?: 'https://www.google.com/maps/embed?origin=mfe&pb=!1m3!2m1!1s3.589290,98.672182!6i17' }}" title="Peta lokasi Head Office PT. Durio Indigo di Medan" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
            </div>
          </div>
        </section>
      </div>
    </main>
@endsection
