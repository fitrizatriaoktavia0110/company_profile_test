@extends('layouts.app')

@section('title', 'Layanan Kami | PT. Durio Indigo')

@section('content')
<main class="w-full pt-[72px] bg-surface min-h-[calc(100vh-72px)]">
      <div class="flex flex-col w-full">
        <!-- 1. PAGE HEADER DENGAN CHEVRON CUT KUNING -->
        <section class="relative w-full bg-primary-container text-on-primary overflow-hidden">
          <!-- Diagonal Chevron Accent Pattern (Right side) -->
          <div class="absolute -right-20 top-0 bottom-0 w-80 lg:w-[480px] bg-secondary-container pointer-events-none transform -skew-x-12 translate-x-12 z-0 opacity-95"></div>
          <div class="absolute -right-8 top-0 bottom-0 w-24 pointer-events-none transform -skew-x-12 translate-x-6 z-0"></div>
          <div class="relative z-10 max-w-[1440px] mx-auto px-margin py-space-2xl">
            <!-- Breadcrumb -->
            <nav class="flex items-center gap-space-xs font-label-md text-label-md text-surface-container-high mb-space-md">
              <a class="hover:text-secondary-container transition-colors" href="{{ url('/') }}">Beranda</a>
              <span class="material-symbols-outlined text-[16px] text-surface-container-high/60">chevron_right</span>
              <span class="text-secondary-container font-bold">Layanan Kami</span>
            </nav>
            <!-- Main Title -->
            <h1 class="font-display-xl text-display-xl text-on-primary tracking-tight max-w-3xl mb-space-sm">Our Services / Layanan Kami</h1>
            <!-- Short Accent Bar -->
            <div class="w-20 h-1.5 bg-secondary-container rounded-pill mb-space-lg"></div>
            <!-- Authentic Brochure Lead Paragraph -->
            <p class="font-body-lg text-body-lg text-surface-container-high max-w-3xl leading-relaxed">PT. Durio Indigo ada dua tipe services, yaitu service produk yang telah kami buat (Simply Information Plantation, Sekolahku, Addku, dll) serta produk custom sesuai dengan pesanan Anda (Absensi, Smartcity, dll).</p>
          </div>
        </section>
        <!-- 2. ENAM BLOK LAYANAN UTAMA (GRID 2x3) -->
        <section class="w-full bg-surface py-space-2xl">
          <div class="max-w-[1440px] mx-auto px-margin">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-space-xl">
              <!-- 01. ERP Developer -->
              <div class="group bg-surface-container-lowest rounded-xl p-space-xl shadow-xs hover:shadow-xl transition-all duration-300 flex flex-col md:flex-row items-start gap-space-lg">
                <!-- Rich Flat Vector Illustration: Large Monitor with System Schematic -->
                <div class="w-28 h-28 shrink-0 rounded-lg bg-surface-container-low flex items-center justify-center p-space-sm">
                  <svg class="w-full h-full" fill="none" viewBox="0 0 96 96" xmlns="http://www.w3.org/2000/svg">
                    <rect fill="#1B2150" height="52" rx="4" width="80" x="8" y="14"></rect>
                    <rect fill="#FFFFFF" height="40" rx="2" width="68" x="14" y="20"></rect>
                    <!-- Screen UI / Modules -->
                    <rect fill="#E5E8F0" height="32" rx="2" width="18" x="18" y="24"></rect>
                    <rect fill="#FDCC18" height="8" rx="1.5" width="38" x="40" y="24"></rect>
                    <rect fill="#2E9E4F" height="8" rx="1.5" width="16" x="40" y="36"></rect>
                    <rect fill="#1B2150" height="8" rx="1.5" width="18" x="60" y="36"></rect>
                    <rect fill="#7ED0FF" height="8" rx="1.5" width="38" x="40" y="48"></rect>
                    <!-- Monitor Stand -->
                    <path d="M42 66L38 80H58L54 66H42Z" fill="#1B2150"></path>
                    <rect fill="#FDCC18" height="4" rx="2" width="36" x="30" y="80"></rect>
                  </svg>
                </div>
                <div class="flex-1">
                  <div class="flex items-center gap-space-xs mb-space-xs">
                    <span class="font-category-eyebrow text-category-eyebrow text-secondary-container bg-primary-container px-2 py-0.5 rounded-xs">01</span>
                    <h2 class="font-headline-md text-headline-md text-primary">ERP Developer</h2>
                  </div>
                  <p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">Produk utama kami adalah memberikan layanan sistem operasi berskala besar (erp) untuk perusahaan-perusahaan multinasional di Indonesia. Produk yang kami kembangkan adalah Simply Information Plantation yang telah digunakan oleh banyak perusahaan kelapa sawit di Indonesia seperti PT. Herfinta.</p>
                </div>
              </div>
              <!-- 02. Mobile App Developer -->
              <div class="group bg-surface-container-lowest rounded-xl p-space-xl shadow-xs hover:shadow-xl transition-all duration-300 flex flex-col md:flex-row items-start gap-space-lg">
                <!-- Rich Flat Vector Illustration: Smartphone with Gears & Interface -->
                <div class="w-28 h-28 shrink-0 rounded-lg bg-surface-container-low flex items-center justify-center p-space-sm">
                  <svg class="w-full h-full" fill="none" viewBox="0 0 96 96" xmlns="http://www.w3.org/2000/svg">
                    <rect fill="#1B2150" height="80" rx="8" width="48" x="24" y="8"></rect>
                    <rect fill="#FFFFFF" height="64" rx="3" width="40" x="28" y="16"></rect>
                    <!-- Phone Speaker & Home Bar -->
                    <rect fill="#FFFFFF" height="2.5" rx="1" width="12" x="42" y="11"></rect>
                    <rect fill="#777680" height="2" rx="1" width="12" x="42" y="74"></rect>
                    <!-- App Card & Gear -->
                    <rect fill="#FDCC18" height="20" rx="3" width="32" x="32" y="22"></rect>
                    <!-- Gear Cog Element -->
                    <circle cx="48" cy="54" fill="#2E9E4F" r="10"></circle>
                    <circle cx="48" cy="54" fill="#FFFFFF" r="4"></circle>
                    <path d="M48 41V45M48 63V67M35 54H39M57 54H61M39 45L42 48M54 60L57 63M39 63L42 60M54 48L57 45" stroke="#1B2150" stroke-linecap="round" stroke-width="3"></path>
                  </svg>
                </div>
                <div class="flex-1">
                  <div class="flex items-center gap-space-xs mb-space-xs">
                    <span class="font-category-eyebrow text-category-eyebrow text-secondary-container bg-primary-container px-2 py-0.5 rounded-xs">02</span>
                    <h2 class="font-headline-md text-headline-md text-primary">Mobile App Developer</h2>
                  </div>
                  <p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">Jika Anda memiliki ide untuk mengembangkan aplikasi mobile (Android / iOS), kami siap membangun sesuai dengan ide yang Anda miliki. Proses yang kami kerjakan mulai dari perancangan, UI UX Desain hingga proses development aplikasi dan implementasi di lapangan.</p>
                </div>
              </div>
              <!-- 03. Managed Service -->
              <div class="group bg-surface-container-lowest rounded-xl p-space-xl shadow-xs hover:shadow-xl transition-all duration-300 flex flex-col md:flex-row items-start gap-space-lg">
                <!-- Rich Flat Vector Illustration: Tech Specialist & Server Rack -->
                <div class="w-28 h-28 shrink-0 rounded-lg bg-surface-container-low flex items-center justify-center p-space-sm">
                  <svg class="w-full h-full" fill="none" viewBox="0 0 96 96" xmlns="http://www.w3.org/2000/svg">
                    <!-- Server Unit -->
                    <rect fill="#1B2150" height="42" rx="4" width="36" x="52" y="12"></rect>
                    <line stroke="#E5E8F0" stroke-linecap="round" stroke-width="2" x1="56" x2="84" y1="22" y2="22"></line>
                    <circle cx="60" cy="30" fill="#FDCC18" r="2"></circle>
                    <circle cx="67" cy="30" fill="#2E9E4F" r="2"></circle>
                    <line stroke="#E5E8F0" stroke-linecap="round" stroke-width="2" x1="56" x2="84" y1="40" y2="40"></line>
                    <circle cx="60" cy="46" fill="#7ED0FF" r="2"></circle>
                    <!-- Specialist Avatar with glasses -->
                    <circle cx="28" cy="32" fill="#1B2150" r="14"></circle>
                    <rect fill="#FDCC18" height="4" rx="2" width="12" x="22" y="30"></rect>
                    <!-- Shoulders & Laptop -->
                    <path d="M12 68C12 54 20 50 28 50C36 50 44 54 44 68H12Z" fill="#2E9E4F"></path>
                    <rect fill="#1B2150" height="22" rx="2" width="34" x="20" y="60"></rect>
                    <rect fill="#FFFFFF" height="13" rx="1" width="28" x="23" y="63"></rect>
                    <path d="M14 82H60L56 86H18L14 82Z" fill="#FDCC18"></path>
                  </svg>
                </div>
                <div class="flex-1">
                  <div class="flex items-center gap-space-xs mb-space-xs">
                    <span class="font-category-eyebrow text-category-eyebrow text-secondary-container bg-primary-container px-2 py-0.5 rounded-xs">03</span>
                    <h2 class="font-headline-md text-headline-md text-primary">Managed Service</h2>
                  </div>
                  <p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">Kami akan memberikan service berupa dukungan pengelolaan, pengawasan hingga perawatan kinerja perusahaan Anda terutama yang berkaitan dengan servis IT (jaringan, aplikasi, sistem, server, dll).</p>
                </div>
              </div>
              <!-- 04. IT Consulting -->
              <div class="group bg-surface-container-lowest rounded-xl p-space-xl shadow-xs hover:shadow-xl transition-all duration-300 flex flex-col md:flex-row items-start gap-space-lg">
                <!-- Rich Flat Vector Illustration: Two Consultants & Roadmap Diagram -->
                <div class="w-28 h-28 shrink-0 rounded-lg bg-surface-container-low flex items-center justify-center p-space-sm">
                  <svg class="w-full h-full" fill="none" viewBox="0 0 96 96" xmlns="http://www.w3.org/2000/svg">
                    <!-- Strategic Solution Chart -->
                    <rect fill="#E5E8F0" height="46" rx="4" width="68" x="14" y="10"></rect>
                    <rect fill="#FFFFFF" height="38" rx="2" width="60" x="18" y="14"></rect>
                    <circle cx="30" cy="30" fill="#FDCC18" r="5"></circle>
                    <circle cx="48" cy="24" fill="#2E9E4F" r="5"></circle>
                    <circle cx="66" cy="36" fill="#1B2150" r="5"></circle>
                    <path d="M34 29L44 25M52 26L62 34" stroke="#1B2150" stroke-linecap="round" stroke-width="2.5"></path>
                    <!-- Two Consultants Discussing -->
                    <circle cx="28" cy="62" fill="#1B2150" r="9"></circle>
                    <path d="M16 86C16 75 22 73 28 73C34 73 40 75 40 86H16Z" fill="#1B2150"></path>
                    <circle cx="68" cy="62" fill="#2E9E4F" r="9"></circle>
                    <path d="M56 86C56 75 62 73 68 73C74 73 80 75 80 86H56Z" fill="#2E9E4F"></path>
                    <rect fill="#FDCC18" height="16" rx="2" width="12" x="42" y="70"></rect>
                  </svg>
                </div>
                <div class="flex-1">
                  <div class="flex items-center gap-space-xs mb-space-xs">
                    <span class="font-category-eyebrow text-category-eyebrow text-secondary-container bg-primary-container px-2 py-0.5 rounded-xs">04</span>
                    <h2 class="font-headline-md text-headline-md text-primary">IT Consulting</h2>
                  </div>
                  <p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">Kami menawarkan konsultasi untuk permasalahan IT Anda, mulai dari riset masalah, pra implementasi hingga tahap akhir implementasi akan kami pandu hingga selesai.</p>
                </div>
              </div>
              <!-- 05. Web Developer -->
              <div class="group bg-surface-container-lowest rounded-xl p-space-xl shadow-xs hover:shadow-xl transition-all duration-300 flex flex-col md:flex-row items-start gap-space-lg">
                <!-- Rich Flat Vector Illustration: Browser Window with Code Elements -->
                <div class="w-28 h-28 shrink-0 rounded-lg bg-surface-container-low flex items-center justify-center p-space-sm">
                  <svg class="w-full h-full" fill="none" viewBox="0 0 96 96" xmlns="http://www.w3.org/2000/svg">
                    <rect fill="#1B2150" height="64" rx="6" width="80" x="8" y="16"></rect>
                    <rect fill="#04093B" height="14" rx="6" width="80" x="8" y="16"></rect>
                    <!-- Browser Dots -->
                    <circle cx="18" cy="23" fill="#FDCC18" r="2.5"></circle>
                    <circle cx="26" cy="23" fill="#2E9E4F" r="2.5"></circle>
                    <circle cx="34" cy="23" fill="#7ED0FF" r="2.5"></circle>
                    <!-- Web View Area -->
                    <rect fill="#FFFFFF" height="38" rx="2" width="68" x="14" y="36"></rect>
                    <!-- Code Glyphs & Layout -->
                    <path d="M26 48L20 54L26 60" stroke="#1B2150" stroke-linecap="round" stroke-linejoin="round" stroke-width="3"></path>
                    <path d="M40 48L46 54L40 60" stroke="#1B2150" stroke-linecap="round" stroke-linejoin="round" stroke-width="3"></path>
                    <rect fill="#FDCC18" height="6" rx="2" width="24" x="52" y="44"></rect>
                    <rect fill="#2E9E4F" height="6" rx="2" width="16" x="52" y="54"></rect>
                  </svg>
                </div>
                <div class="flex-1">
                  <div class="flex items-center gap-space-xs mb-space-xs">
                    <span class="font-category-eyebrow text-category-eyebrow text-secondary-container bg-primary-container px-2 py-0.5 rounded-xs">05</span>
                    <h2 class="font-headline-md text-headline-md text-primary">Web Developer</h2>
                  </div>
                  <p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">Selain mobile, kami juga mampu mengembangkan aplikasi berbasis website sesuai dengan kebutuhan Anda dengan teknologi terkini. Aplikasi web ini juga bisa diintegrasikan dengan mobile app melalui API.</p>
                </div>
              </div>
              <!-- 06. Hosting & Security -->
              <div class="group bg-surface-container-lowest rounded-xl p-space-xl shadow-xs hover:shadow-xl transition-all duration-300 flex flex-col md:flex-row items-start gap-space-lg">
                <!-- Rich Flat Vector Illustration: Tiered Server Unit, Security Shield & Cloud -->
                <div class="w-28 h-28 shrink-0 rounded-lg bg-surface-container-low flex items-center justify-center p-space-sm">
                  <svg class="w-full h-full" fill="none" viewBox="0 0 96 96" xmlns="http://www.w3.org/2000/svg">
                    <!-- Multi-tier Server Rack -->
                    <rect fill="#1B2150" height="18" rx="3" width="64" x="16" y="24"></rect>
                    <circle cx="24" cy="33" fill="#2E9E4F" r="2.5"></circle>
                    <rect fill="#FFFFFF" height="4" rx="2" width="38" x="34" y="31"></rect>
                    <rect fill="#1B2150" height="18" rx="3" width="64" x="16" y="48"></rect>
                    <circle cx="24" cy="57" fill="#FDCC18" r="2.5"></circle>
                    <rect fill="#FFFFFF" height="4" rx="2" width="38" x="34" y="55"></rect>
                    <!-- Security Shield -->
                    <path d="M68 62L82 68V80C82 87 76 92 68 94C60 92 54 87 54 80V68L68 62Z" fill="#2E9E4F"></path>
                    <!-- Checkmark / Lock Inside Shield -->
                    <path d="M64 78L67 81L73 74" stroke="#FFFFFF" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"></path>
                    <!-- Cloud Badge on Top -->
                    <path d="M48 8C43 8 39 11 38 15C34 15 30 18 30 22C30 23 30 24 31 24H65C66 24 66 23 66 22C66 18 62 15 58 15C57 11 53 8 48 8Z" fill="#FDCC18"></path>
                  </svg>
                </div>
                <div class="flex-1">
                  <div class="flex items-center gap-space-xs mb-space-xs">
                    <span class="font-category-eyebrow text-category-eyebrow text-secondary-container bg-primary-container px-2 py-0.5 rounded-xs">06</span>
                    <h2 class="font-headline-md text-headline-md text-primary">Hosting &amp; Security</h2>
                  </div>
                  <p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">Layanan kami meliputi hosting Windows dan Linux Server. Pengembangan server intranet, email server, sertifikat SSL, serta produk khusus email lainnya.</p>
                </div>
              </div>
            </div>
          </div>
        </section>
        <!-- 3. BANNER CTA DENGAN AKSEN CHEVRON KUNING MIRING -->
        <section class="w-full pb-space-2xl bg-surface">
          <div class="max-w-[1440px] mx-auto px-margin">
            <div class="relative w-full bg-primary-container text-on-primary rounded-xl overflow-hidden shadow-xl">
              <!-- Slanted Yellow Chevron Cut on Right -->
              <div class="absolute right-0 top-0 bottom-0 w-72 lg:w-96 bg-secondary-container pointer-events-none transform -skew-x-12 translate-x-16 z-0"></div>
              <div class="absolute right-36 top-0 bottom-0 w-16 bg-surface-container-lowest/10 pointer-events-none transform -skew-x-12 translate-x-8 z-0"></div>
              <div class="relative z-10 px-space-xl py-space-2xl flex flex-col lg:flex-row items-start lg:items-center justify-between gap-space-xl">
                <div class="max-w-2xl">
                  <h2 class="font-headline-lg text-headline-lg text-on-primary tracking-tight mb-space-sm">Butuh Solusi Khusus Sesuai Alur Bisnis Anda?</h2>
                  <p class="font-body-lg text-body-lg text-surface-container-high leading-relaxed">Kami siap mendiskusikan kebutuhan arsitektur dan rancang bangun sistem bersama tim konsultan kami.</p>
                </div>
                <!-- Solid Yellow CTA Button with Navy Text -->
                <div class="shrink-0">
                  <a class="inline-flex items-center justify-center px-space-xl py-space-md bg-secondary-container hover:bg-secondary-fixed-dim text-primary-container font-label-md text-label-md font-bold uppercase rounded-lg shadow-[0px_4px_0px_#C9A100] transition-all transform hover:-translate-y-0.5" href="{{ url('/kontak') }}">
                    Hubungi Kami
                    <span class="material-symbols-outlined ml-space-xs text-[20px]">arrow_forward</span>
                  </a>
                </div>
              </div>
            </div>
          </div>
        </section>
      </div>
    </main>
@endsection
