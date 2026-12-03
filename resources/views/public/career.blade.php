@extends('layouts.app')

@section('title', $page->meta_title ?? 'Karir | PT. Durio Indigo')
@if ($page?->meta_description || $siteSettings->site_description)
    @section('meta_description', $page?->meta_description ?? $siteSettings->site_description)
@endif

@section('content')
<main class="w-full pt-[72px] bg-surface min-h-[calc(100vh-72px)]">
      <div class="flex flex-col w-full">
        <!-- Hero Section with Collaborative Tech Team Overhead Visual and Deep Navy Overlay -->
        <section
          class="relative w-full overflow-hidden bg-primary-container text-on-primary"
          data-section="hero" data-layout="{{ $hero?->extra_data['layout_variant'] ?? 'default' }}"
        >
          <!-- Background Image Layer -->
          <x-media
            :page="$page"
            k="career.hero.bg"
            alt="Tim teknologi Durio Indigo dilihat dari atas"
            class="absolute inset-0 w-full h-full object-cover opacity-30 mix-blend-luminosity scale-105 transition-transform duration-1000"
            src="{{ asset('assets/images/top-down-team.png') }}"
          />
          <!-- Deep Navy Geometric Gradient & Angular Scrim -->
          <div
            class="absolute inset-0 bg-gradient-to-r from-primary-container via-primary-container/90 to-primary/80"
          ></div>
          <div
            class="absolute right-0 top-0 bottom-0 w-1/3 bg-gradient-to-l from-on-tertiary-container/10 to-transparent hidden lg:block pointer-events-none"
          ></div>
          <div
            class="relative max-w-[1440px] mx-auto px-margin py-space-2xl md:py-32 flex flex-col justify-center min-h-[460px]"
          >
            <!-- Micro-Tracked Eyebrow Taxonomy Marker -->
            <div class="flex items-center gap-space-sm mb-space-md">
              <span
                class="inline-block h-1.5 w-1.5 rounded-full bg-secondary-container"
              ></span>
              <span
                class="font-label-sm text-label-sm uppercase tracking-wider text-surface-container-high"
              >
                Medan &amp; Remote • Est. 2010
              </span>
            </div>
            <!-- Main Headline Grouping -->
            <div class="max-w-3xl">
              <h1
                class="font-display-xl text-display-xl text-on-primary tracking-tight mb-space-md font-extrabold"
                data-section-title
              >
                {{ $hero?->title ?? 'Karir & Kolaborasi' }}
              </h1>
              <p
                class="font-headline-sm text-headline-sm text-surface-container-high font-normal leading-relaxed mb-space-lg"
                data-section-subtitle
              >
                {{ $hero?->subtitle ?? 'Bergabunglah bersama tim rekayasa perangkat lunak dan solusi enterprise kami di Medan. Bangun ekosistem teknologi yang menggerakkan industri strategis Nusantara.' }}
              </p>
            </div>
            <!-- Key Metrics Strip -->
            <div
              class="pt-space-md border-t border-white/10 flex flex-wrap items-center gap-x-12 gap-y-4"
            >
              <div class="flex flex-col">
                <span
                  class="font-headline-md text-headline-md font-extrabold text-secondary-container"
                  >14+</span
                >
                <span
                  class="font-body-sm text-body-sm text-surface-container-high"
                  >Tahun Dedikasi Rekayasa</span
                >
              </div>
              <div class="w-px h-8 bg-white/10 hidden sm:block"></div>
              <div class="flex flex-col">
                <span
                  class="font-headline-md text-headline-md font-extrabold text-on-tertiary-container"
                  >80+</span
                >
                <span
                  class="font-body-sm text-body-sm text-surface-container-high"
                  >Implementasi Skala Enterprise</span
                >
              </div>
              <div class="w-px h-8 bg-white/10 hidden sm:block"></div>
              <div class="flex flex-col">
                <span
                  class="font-headline-md text-headline-md font-extrabold text-secondary-container"
                  >Medan</span
                >
                <span
                  class="font-body-sm text-body-sm text-surface-container-high"
                  >Kantor Pusat Graha Mangatur</span
                >
              </div>
            </div>
          </div>
          <!-- The Chevron Angle Transition -->
          <div
            class="w-full h-8 bg-surface"
            style="clip-path: polygon(0 100%, 100% 0, 100% 100%)"
          ></div>
        </section>
        <!-- Culture & Values Section (Modern Kinetic Corporate Style) -->
        <section class="w-full bg-surface py-space-2xl">
          <div class="max-w-[1440px] mx-auto px-margin">
            <!-- Section Header -->
            <div
              class="flex flex-col lg:flex-row lg:items-end justify-between gap-space-lg mb-space-2xl"
            >
              <div class="max-w-2xl">
                <div
                  class="inline-flex items-center gap-2 text-secondary font-category-eyebrow text-category-eyebrow tracking-widest uppercase mb-space-xs"
                >
                  <span
                    class="material-symbols-outlined text-secondary-fixed-dim"
                    style="
                      font-size: 16px;
                      font-variation-settings: &quot;FILL&quot; 1;
                    "
                    >stars</span
                  >
                  BUDAYA KERJA KAMI
                </div>
                <h2
                  class="font-headline-lg text-headline-lg text-primary tracking-tight font-bold"
                >
                  Kenapa Bertumbuh Bersama PT. Durio Indigo?
                </h2>
              </div>
              <div class="max-w-xl">
                <p
                  class="font-body-md text-body-md text-on-surface-variant leading-relaxed"
                >
                  Kami memberdayakan talenta digital — software engineers, UI/UX
                  designers, dan IT consultants — untuk bereksplorasi secara
                  otonom dalam merancang solusi ERP industri perkebunan, sistem
                  logistik berskala nasional, dan arsitektur aplikasi mutakhir.
                </p>
              </div>
            </div>
            <!-- 3 Primary Culture Pillar Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter">
              <!-- Pillar Card 1: Inovasi & Teknologi -->
              <div
                class="bg-surface-container-lowest rounded p-space-xl flex flex-col justify-between shadow-sm hover:shadow-md transition-shadow group relative overflow-hidden"
              >
                <div
                  class="absolute top-0 left-0 right-0 h-1 bg-surface-container-highest group-hover:bg-[#4E8F66] transition-colors"
                ></div>
                <div>
                  <div
                    class="w-12 h-12 rounded bg-surface-container flex items-center justify-center mb-space-lg text-[#4E8F66]"
                  >
                    <span
                      class="material-symbols-outlined"
                      style="
                        font-size: 28px;
                        font-variation-settings: &quot;FILL&quot; 1;
                      "
                      >terminal</span
                    >
                  </div>
                  <span
                    class="font-category-eyebrow text-category-eyebrow uppercase text-[#4E8F66] block mb-space-xs"
                    >Pilar 01 • Stabilitas &amp; Kecepatan</span
                  >
                  <h3
                    class="font-headline-sm text-headline-sm text-primary font-bold mb-space-sm"
                  >
                    Inovasi &amp; Teknologi Terkini
                  </h3>
                  <p
                    class="font-body-md text-body-md text-on-surface-variant leading-relaxed mb-space-md"
                  >
                    Mengeksplorasi ekosistem modern mulai dari arsitektur
                    backend Laravel berskala tinggi, microservices, PostgreSQL
                    query optimization, hingga Flutter multiplatform untuk
                    kebutuhan operasional enterprise tanpa kompromi.
                  </p>
                </div>
                <div
                  class="pt-space-md flex flex-wrap gap-1.5 border-t border-surface-container"
                >
                  <span
                    class="px-2 py-0.5 rounded bg-surface-container-low text-primary font-label-sm text-label-sm"
                    >PostgreSQL</span
                  >
                  <span
                    class="px-2 py-0.5 rounded bg-surface-container-low text-primary font-label-sm text-label-sm"
                    >Laravel</span
                  >
                  <span
                    class="px-2 py-0.5 rounded bg-surface-container-low text-primary font-label-sm text-label-sm"
                    >Flutter</span
                  >
                  <span
                    class="px-2 py-0.5 rounded bg-surface-container-low text-primary font-label-sm text-label-sm"
                    >Cloud ERP</span
                  >
                </div>
              </div>
              <!-- Pillar Card 2: Karir Berkelanjutan -->
              <div
                class="bg-surface-container-lowest rounded p-space-xl flex flex-col justify-between shadow-sm hover:shadow-md transition-shadow group relative overflow-hidden"
              >
                <div
                  class="absolute top-0 left-0 right-0 h-1 bg-surface-container-highest group-hover:bg-[#7CC4E6] transition-colors"
                ></div>
                <div>
                  <div
                    class="w-12 h-12 rounded bg-surface-container flex items-center justify-center mb-space-lg text-on-tertiary-container"
                  >
                    <span
                      class="material-symbols-outlined"
                      style="
                        font-size: 28px;
                        font-variation-settings: &quot;FILL&quot; 1;
                      "
                      >trending_up</span
                    >
                  </div>
                  <span
                    class="font-category-eyebrow text-category-eyebrow uppercase text-on-tertiary-container block mb-space-xs"
                    >Pilar 02 • Jenjang Progresif</span
                  >
                  <h3
                    class="font-headline-sm text-headline-sm text-primary font-bold mb-space-sm"
                  >
                    Pengembangan Berkelanjutan
                  </h3>
                  <p
                    class="font-body-md text-body-md text-on-surface-variant leading-relaxed mb-space-md"
                  >
                    Mentoring terstruktur dari principal engineer, alokasi waktu
                    riset mandiri, serta sertifikasi industri formal. Setiap
                    kontribusi Anda diakui dengan roadmap karir yang transparan
                    dan fleksibilitas hybrid.
                  </p>
                </div>
                <div
                  class="pt-space-md flex flex-wrap gap-1.5 border-t border-surface-container"
                >
                  <span
                    class="px-2 py-0.5 rounded bg-surface-container-low text-primary font-label-sm text-label-sm"
                    >Direct Mentorship</span
                  >
                  <span
                    class="px-2 py-0.5 rounded bg-surface-container-low text-primary font-label-sm text-label-sm"
                    >Tech Workshops</span
                  >
                  <span
                    class="px-2 py-0.5 rounded bg-surface-container-low text-primary font-label-sm text-label-sm"
                    >Leadership Path</span
                  >
                </div>
              </div>
              <!-- Pillar Card 3: Dampak Riil -->
              <div
                class="bg-surface-container-lowest rounded p-space-xl flex flex-col justify-between shadow-sm hover:shadow-md transition-shadow group relative overflow-hidden"
              >
                <div
                  class="absolute top-0 left-0 right-0 h-1 bg-surface-container-highest group-hover:bg-secondary-container transition-colors"
                ></div>
                <div>
                  <div
                    class="w-12 h-12 rounded bg-surface-container flex items-center justify-center mb-space-lg text-secondary-container"
                  >
                    <span
                      class="material-symbols-outlined"
                      style="
                        font-size: 28px;
                        font-variation-settings: &quot;FILL&quot; 1;
                      "
                      >domain_add</span
                    >
                  </div>
                  <span
                    class="font-category-eyebrow text-category-eyebrow uppercase text-secondary block mb-space-xs"
                    >Pilar 03 • Nilai Signifikan</span
                  >
                  <h3
                    class="font-headline-sm text-headline-sm text-primary font-bold mb-space-sm"
                  >
                    Dampak Terhadap Industri
                  </h3>
                  <p
                    class="font-body-md text-body-md text-on-surface-variant leading-relaxed mb-space-md"
                  >
                    Karya Anda tidak berhenti di repositori demo; sistem
                    enterprise kami beroperasi nyata di pabrik kelapa sawit,
                    perkebunan luas, rumah sakit rujukan, dan lembaga
                    pemerintahan dari Medan hingga pelosok Indonesia.
                  </p>
                </div>
                <div
                  class="pt-space-md flex flex-wrap gap-1.5 border-t border-surface-container"
                >
                  <span
                    class="px-2 py-0.5 rounded bg-surface-container-low text-primary font-label-sm text-label-sm"
                    >Agro-Industry Impact</span
                  >
                  <span
                    class="px-2 py-0.5 rounded bg-surface-container-low text-primary font-label-sm text-label-sm"
                    >GovTech</span
                  >
                  <span
                    class="px-2 py-0.5 rounded bg-surface-container-low text-primary font-label-sm text-label-sm"
                    >Mission Critical</span
                  >
                </div>
              </div>
            </div>
          </div>
        </section>
        <!-- Job Openings Directory Section -->
        <section class="w-full bg-surface-container-low py-space-2xl">
          <div class="max-w-[1440px] mx-auto px-margin">
            @if ($careers->isEmpty())
            <!-- Section Title & Status Filters -->
            <div
              class="bg-surface-container-lowest rounded p-space-2xl text-center flex flex-col items-center justify-center py-20 border border-surface-container"
            >
              <div
                class="w-12 h-12 rounded-full bg-surface-container-low flex items-center justify-center mb-space-md text-outline"
              >
                <span class="material-symbols-outlined" style="font-size: 28px"
                  >work_off</span
                >
              </div>
              <h3
                class="font-headline-md text-headline-md text-primary font-bold mb-space-xs tracking-tight"
              >
                Tidak Ada Pekerjaan
              </h3>
              <p
                class="font-body-md text-body-md text-on-surface-variant max-w-lg leading-relaxed"
              >
                Saat ini belum ada posisi pekerjaan yang dibuka. Silakan periksa
                kembali secara berkala.
              </p>
            </div>
            @else
            <!-- Job List Grid -->
            <div class="flex flex-col gap-gutter">
              @foreach ($careers as $career)
                <div class="bg-surface-container-lowest rounded p-space-xl border border-surface-container shadow-sm hover:shadow-md transition-shadow flex flex-col lg:flex-row lg:items-center justify-between gap-space-lg">
                  <div class="flex-1">
                    <div class="flex flex-wrap items-center gap-space-xs mb-space-xs">
                      <span class="px-2 py-0.5 rounded bg-secondary-container text-primary-container font-label-sm text-label-sm font-bold uppercase tracking-wider">{{ $career->employment_type }}</span>
                      <span class="px-2 py-0.5 rounded bg-surface-container-low text-primary font-label-sm text-label-sm">{{ $career->department }}</span>
                      <span class="flex items-center gap-1 px-2 py-0.5 rounded bg-surface-container-low text-on-surface-variant font-label-sm text-label-sm">
                        <span class="material-symbols-outlined" style="font-size: 14px;">location_on</span>
                        {{ $career->location }}
                      </span>
                    </div>
                    <h3 class="font-headline-md text-headline-md text-primary font-bold tracking-tight mb-space-xs">{{ $career->title }}</h3>
                    <p class="font-body-md text-body-md text-on-surface-variant leading-relaxed max-w-3xl">{{ $career->description }}</p>
                    @if ($career->deadline)
                      <p class="font-label-sm text-label-sm text-on-surface-variant mt-space-sm">Batas lamaran: {{ $career->deadline->format('d M Y') }}</p>
                    @endif
                  </div>
                  <div class="shrink-0">
                    <a class="inline-flex items-center justify-center px-space-xl py-space-md bg-secondary-container hover:bg-secondary-fixed-dim text-primary-container font-label-md text-label-md font-bold uppercase rounded-lg shadow-[0px_4px_0px_#C9A100] transition-all transform hover:-translate-y-0.5" href="{{ $career->application_url ?: ($career->application_email ? 'mailto:'.$career->application_email : '#') }}">
                      Lamar Sekarang
                      <span class="material-symbols-outlined ml-space-xs text-[20px]">arrow_forward</span>
                    </a>
                  </div>
                </div>
              @endforeach
            </div>
            @endif
            <!-- Spontaneous Application Banner (Matching Reference Layout Note) -->
          </div>
        </section>
        <!-- Office & Team Atmosphere Showcase with Reference Continuity -->

        <!-- Interactive Hiring FAQ / Quick Clarification Accordion -->
      </div>
    </main>
@endsection
