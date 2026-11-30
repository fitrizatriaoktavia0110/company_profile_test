{{-- Kerangka bersama hasil pemisahan head, navbar, dan footer dari durio-indigo/index.html. --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'PT. Durio Indigo')</title>
    <link rel="icon" href="{{ asset('assets/images/durioLogo.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&amp;display=swap">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('assets/css/output.css') }}">
  </head>
  <body class="bg-surface font-body-md text-body-md text-on-surface antialiased">
<header class="fixed top-0 left-0 right-0 z-50 bg-surface-container-lowest/80 backdrop-blur-md border-b border-[#E1E4ED]/70">
      <div class="h-[72px] max-w-[1440px] mx-auto px-margin flex items-center justify-between">
        <div class="flex items-center gap-space-sm">
          <a class="flex items-center" href="{{ url('/') }}">
            <img alt="Durio Indigo" class="h-12 w-auto object-contain" src="{{ asset('assets/images/durioLogo.png') }}">
          </a>
        </div>
        <nav class="hidden lg:flex items-center gap-space-xl h-[72px]">
          <a @if(request()->route()->named('home')) aria-current="page" @endif class="h-[72px] inline-flex items-center transition-colors border-b-2 {{ request()->route()->named('home') ? 'border-secondary-container text-primary font-bold' : 'border-transparent font-label-md text-label-md text-on-surface-variant hover:text-primary' }}" href="{{ url('/') }}">Beranda</a>
          <a @if(request()->route()->named('about')) aria-current="page" @endif class="h-[72px] inline-flex items-center transition-colors border-b-2 {{ request()->route()->named('about') ? 'border-secondary-container text-primary font-bold' : 'border-transparent font-label-md text-label-md text-on-surface-variant hover:text-primary' }}" href="{{ url('/tentang') }}">Tentang</a>
          <a @if(request()->route()->named('services')) aria-current="page" @endif class="h-[72px] inline-flex items-center transition-colors border-b-2 {{ request()->route()->named('services') ? 'border-secondary-container text-primary font-bold' : 'border-transparent font-label-md text-label-md text-on-surface-variant hover:text-primary' }}" href="{{ url('/layanan') }}">Layanan</a>
          <a @if(request()->route()->named('portfolio')) aria-current="page" @endif class="h-[72px] inline-flex items-center transition-colors border-b-2 {{ request()->route()->named('portfolio') ? 'border-secondary-container text-primary font-bold' : 'border-transparent font-label-md text-label-md text-on-surface-variant hover:text-primary' }}" href="{{ url('/portofolio') }}">Portofolio</a>
          <a @if(request()->route()->named('career')) aria-current="page" @endif class="h-[72px] inline-flex items-center transition-colors border-b-2 {{ request()->route()->named('career') ? 'border-secondary-container text-primary font-bold' : 'border-transparent font-label-md text-label-md text-on-surface-variant hover:text-primary' }}" href="{{ url('/karir') }}">Karir</a>
        </nav>
        <div class="flex items-center">
          <a @if(request()->route()->named('contact')) aria-current="page" @endif class="inline-flex items-center justify-center px-space-lg py-space-sm bg-secondary-container hover:bg-secondary-fixed-dim text-primary-container font-label-md text-label-md font-bold uppercase rounded-lg shadow-[0px_3px_0px_#C9A100] transition-all transform hover:-translate-y-0.5" href="{{ url('/kontak') }}">Hubungi Kami</a>
        </div>
      </div>
    </header>
    @yield('content')
<footer class="w-full bg-primary-container text-on-primary pt-space-2xl pb-space-lg">
      <div class="max-w-[1440px] mx-auto px-margin">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-gutter pb-space-2xl border-b border-white/10">
          <div class="md:col-span-5 flex flex-col pr-space-lg">
            <div class="mb-space-md bg-transparent inline-block p-space-xs rounded-xs w-fit">
              <img alt="Durio Indigo" class="h-12 w-auto object-contain p-1" src="{{ asset('assets/images/durioLogo.png') }}">
            </div>
            <p class="font-headline-sm text-headline-sm text-secondary-container mb-space-sm font-bold">Take your business to the next level.</p>
            <p class="font-body-sm text-body-sm text-surface-container-high leading-relaxed max-w-md">Mitra transformasi digital terkemuka yang menghadirkan solusi perangkat lunak skala enterprise terpercaya, berkinerja tinggi, dan adaptif untuk percepatan pertumbuhan bisnis Anda.</p>
          </div>
          <div class="md:col-span-3 flex flex-col">
            <h4 class="font-category-eyebrow text-category-eyebrow uppercase text-secondary-container mb-space-md">Navigasi</h4>
            <ul class="flex flex-col gap-space-sm font-body-sm text-body-sm">
              <li class="flex">
                <a class="text-surface-container-high hover:text-secondary-container transition-colors" href="{{ url('/') }}">Beranda</a>
              </li>
              <li class="flex">
                <a class="text-surface-container-high hover:text-secondary-container transition-colors" href="{{ url('/tentang') }}">Tentang</a>
              </li>
              <li class="flex">
                <a class="text-surface-container-high hover:text-secondary-container transition-colors" href="{{ url('/layanan') }}">Layanan</a>
              </li>
              <li class="flex">
                <a class="text-surface-container-high hover:text-secondary-container transition-colors" href="{{ url('/portofolio') }}">Portofolio &amp; Produk</a>
              </li>
              <li class="flex">
                <a class="text-surface-container-high hover:text-secondary-container transition-colors" href="{{ url('/karir') }}">Karir</a>
              </li>
              <li class="flex">
                <a class="text-surface-container-high hover:text-secondary-container transition-colors" href="{{ url('/kontak') }}">Hubungi Kami</a>
              </li>
            </ul>
          </div>
          <div class="md:col-span-4 flex flex-col">
            <h4 class="font-category-eyebrow text-category-eyebrow uppercase text-secondary-container mb-space-md">Kontak &amp; Kantor</h4>
            <div class="flex flex-col gap-space-md font-body-sm text-body-sm text-surface-container-high">
              <div>
                <strong class="text-on-primary font-bold"><span class="material-symbols-outlined footer-contact-icon" aria-hidden="true">apartment</span><span>Head Office</span></strong>
                <div class="footer-contact-row">
                  <span class="material-symbols-outlined footer-contact-icon" aria-hidden="true">location_on</span>
                  <address class="not-italic">Graha Mangatur ll<br>Jl. Kapten Maulana Lubis No. 9<br>Medan, Sumatera Utara</address>
                </div>
                <a class="footer-contact-link" href="tel:+626130002772"><span class="material-symbols-outlined footer-contact-icon" aria-hidden="true">call</span><span>+6261 30002772</span></a>
                <a class="footer-contact-link" href="mailto:info@durioindigo.co.id"><span class="material-symbols-outlined footer-contact-icon" aria-hidden="true">mail</span><span>info@durioindigo.co.id</span></a>
              </div>
              <div>
                <strong class="text-on-primary font-bold"><span class="material-symbols-outlined footer-contact-icon" aria-hidden="true">apartment</span><span>Yogyakarta</span></strong>
                <div class="footer-contact-row">
                  <span class="material-symbols-outlined footer-contact-icon" aria-hidden="true">location_on</span>
                  <address class="not-italic">Jl. Krangan No.44,<br>Cokrodiningratan, Kec. Jetis,<br>Kota Yogyakarta, Daerah<br>Istimewa Yogyakarta 55233</address>
                </div>
                <a class="footer-contact-link" href="tel:+622742800276"><span class="material-symbols-outlined footer-contact-icon" aria-hidden="true">call</span><span>0274 2800276</span></a>
              </div>
            </div>
          </div>
        </div>
        <div class="pt-space-lg flex flex-col md:flex-row items-center justify-between gap-space-md">
          <p class="font-body-sm text-body-sm text-surface-container-high">© 2026 PT. Durio Indigo. Hak Cipta Dilindungi Undang-Undang.</p>
          <p class="font-label-sm text-label-sm font-bold tracking-widest text-secondary-container uppercase">EST. 2010 • MEDAN, INDONESIA</p>
        </div>
      </div>
    </footer>
  </body>
</html>