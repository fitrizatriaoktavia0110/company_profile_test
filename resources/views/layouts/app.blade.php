{{-- Kerangka bersama hasil pemisahan head, navbar, dan footer dari durio-indigo/index.html. --}}
@php
    $logo = asset($siteSettings->logo_light ?: 'assets/images/durioLogo.png');
    $headingFont = $siteSettings->font_heading ?: 'Plus Jakarta Sans';
    $bodyFont = $siteSettings->font_body ?: 'Plus Jakarta Sans';
    $headerStyle = $siteSettings->header_style ?: 'sticky';
    $radiusScale = [
        'sharp' => ['0rem', '0rem', '0rem', '0rem', '0rem', '0rem', '0rem'],
        'rounded-md' => ['0.125rem', '0.25rem', '0.375rem', '0.5rem', '0.75rem', '1rem', '1.5rem'],
        'rounded-2xl' => ['0.375rem', '0.5rem', '0.75rem', '1rem', '1.5rem', '2rem', '2.5rem'],
    ][$siteSettings->border_radius ?: 'rounded-md'];
    $radiusNames = ['xs', 'sm', 'md', 'lg', 'xl', '2xl', '3xl'];
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', $siteSettings->site_name ?: 'PT. Durio Indigo')</title>
    <meta name="description" content="@yield('meta_description', $siteSettings->site_description ?: 'PT. Durio Indigo membangun ERP, aplikasi web, dan aplikasi mobile untuk perkebunan, pendidikan, pemerintahan, dan bisnis.')">
    <link rel="icon" href="{{ asset($siteSettings->favicon ?: 'assets/images/durioLogo.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&amp;display=swap">
    @foreach (array_unique([$headingFont, $bodyFont]) as $font)
        @if ($font !== 'Plus Jakarta Sans')
            <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family={{ str_replace(' ', '+', $font) }}:wght@400;600;700;800&amp;display=swap">
        @endif
    @endforeach
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root {
            --color-primary: {{ $siteSettings->primary_color ?: '#2c3364' }};
            --color-primary-container: {{ $siteSettings->primary_color ?: '#333a6e' }};
            --color-secondary-container: {{ $siteSettings->secondary_color ?: '#efd071' }};
            --color-surface: {{ $siteSettings->background_color ?: '#ffffff' }};
            --font-headline-sm: '{{ $headingFont }}', sans-serif;
            --font-headline-md: '{{ $headingFont }}', sans-serif;
            --font-headline-lg: '{{ $headingFont }}', sans-serif;
            --font-display-xl: '{{ $headingFont }}', sans-serif;
            --font-category-eyebrow: '{{ $headingFont }}', sans-serif;
            --font-body-sm: '{{ $bodyFont }}', sans-serif;
            --font-body-md: '{{ $bodyFont }}', sans-serif;
            --font-body-lg: '{{ $bodyFont }}', sans-serif;
            --font-label-sm: '{{ $bodyFont }}', sans-serif;
            --font-label-md: '{{ $bodyFont }}', sans-serif;
            @foreach ($radiusNames as $i => $name)
                --radius-{{ $name }}: {{ $radiusScale[$i] }};
            @endforeach
        }
        body[data-header="static"] main { padding-top: 0 !important; }
        /* Varian tata letak section; JS visual editor hanya mengganti atribut data-layout. */
        [data-section][data-layout="centered"] .ve-row { flex-direction: column; align-items: center; text-align: center; }
        [data-section="visi-misi"][data-layout="centered"] .ve-vm-grid { display: flex; flex-direction: column; }
        [data-section="culture"][data-layout="grid-2"] .ve-culture-planet { display: none; }
        [data-section="culture"][data-layout="grid-2"] .ve-culture-col { grid-column: span 6; }
        [data-section="csr"][data-layout="centered"] .ve-csr-body { columns: 1; max-width: 48rem; margin-inline: auto; }
        [data-section="csr"][data-layout="grid-3"] .ve-csr-body { columns: 3; }
    </style>
  </head>
  <body data-header="{{ $headerStyle }}" class="bg-surface font-body-md text-body-md text-on-surface antialiased">
<header class="{{ $headerStyle === 'static' ? 'relative' : 'fixed top-0 left-0 right-0' }} z-50 bg-surface-container-lowest/80 backdrop-blur-md border-b border-[#E1E4ED]/70">
      <div class="h-[72px] max-w-[1440px] mx-auto px-margin flex items-center justify-between">
        <div class="flex items-center gap-space-sm">
          <a class="flex items-center" href="{{ url('/') }}">
            <img alt="{{ $siteSettings->site_name ?: 'Durio Indigo' }}" class="h-12 w-auto object-contain" src="{{ $logo }}">
          </a>
        </div>
        <nav class="hidden lg:flex items-center gap-space-xl h-[72px]">
          @foreach ($navItems as $item)
            @php $isActive = request()->is(ltrim($item->url, '/') ?: '/'); @endphp
            <div class="relative group h-[72px] flex items-center">
              <a @if($isActive) aria-current="page" @endif class="h-[72px] inline-flex items-center transition-colors border-b-2 {{ $isActive ? 'border-secondary-container text-primary font-bold' : 'border-transparent font-label-md text-label-md text-on-surface-variant hover:text-primary' }}" href="{{ url($item->url) }}" target="{{ $item->target }}" @if ($item->target === '_blank') rel="noopener noreferrer" @endif>{{ $item->label }}</a>
              @if ($item->children->isNotEmpty())
                <div class="hidden group-hover:flex flex-col absolute top-[72px] left-0 min-w-48 bg-surface-container-lowest border border-outline-variant/40 rounded-lg shadow-lg py-space-sm z-50">
                  @foreach ($item->children as $child)
                    <a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-primary transition-colors" href="{{ url($child->url) }}" target="{{ $child->target }}" @if ($child->target === '_blank') rel="noopener noreferrer" @endif>{{ $child->label }}</a>
                  @endforeach
                </div>
              @endif
            </div>
          @endforeach
        </nav>
        <div class="flex items-center gap-space-sm">
          <a @if(request()->routeIs('contact')) aria-current="page" @endif class="hidden sm:inline-flex items-center justify-center px-space-lg py-space-sm bg-secondary-container hover:bg-secondary-fixed-dim text-primary-container font-label-md text-label-md font-bold uppercase rounded-lg shadow-[0px_3px_0px_#C9A100] transition-all transform hover:-translate-y-0.5" href="{{ url('/kontak') }}">Hubungi Kami</a>
          <details class="relative lg:hidden">
            <summary class="cursor-pointer list-none inline-flex h-10 w-10 items-center justify-center rounded-lg border border-outline-variant/60 text-primary" aria-label="Buka menu navigasi">
              <span class="material-symbols-outlined">menu</span>
            </summary>
            <div class="absolute right-0 top-full mt-2 z-50 flex w-64 max-h-[70vh] flex-col overflow-y-auto rounded-lg border border-outline-variant/40 bg-surface-container-lowest p-space-sm shadow-lg">
              @foreach ($navItems as $item)
                <a class="rounded-md px-space-sm py-space-xs font-label-md text-label-md font-bold text-on-surface hover:bg-surface-container" href="{{ url($item->url) }}" target="{{ $item->target }}" @if ($item->target === '_blank') rel="noopener noreferrer" @endif>{{ $item->label }}</a>
                @foreach ($item->children as $child)
                  <a class="rounded-md pl-space-lg pr-space-sm py-space-xs font-label-md text-label-md text-on-surface-variant hover:bg-surface-container" href="{{ url($child->url) }}" target="{{ $child->target }}" @if ($child->target === '_blank') rel="noopener noreferrer" @endif>{{ $child->label }}</a>
                @endforeach
              @endforeach
              <a class="mt-space-xs inline-flex items-center justify-center rounded-lg bg-secondary-container px-space-md py-space-sm font-label-sm text-label-sm font-bold uppercase text-primary-container" href="{{ url('/kontak') }}">Hubungi Kami</a>
            </div>
          </details>
        </div>
      </div>
    </header>
    @yield('content')
<footer class="w-full bg-primary-container text-on-primary pt-space-2xl pb-space-lg">
      <div class="max-w-[1440px] mx-auto px-margin">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-gutter pb-space-2xl border-b border-white/10">
          <div class="md:col-span-5 flex flex-col pr-space-lg">
            <div class="mb-space-md bg-transparent inline-block p-space-xs rounded-xs w-fit">
              <img alt="{{ $siteSettings->site_name ?: 'Durio Indigo' }}" class="h-12 w-auto object-contain p-1" src="{{ $logo }}">
            </div>
            <p class="font-headline-sm text-headline-sm text-secondary-container mb-space-sm font-bold">{{ $siteSettings->site_tagline ?: 'Take your business to the next level.' }}</p>
            <p class="font-body-sm text-body-sm text-surface-container-high leading-relaxed max-w-md">{{ $siteSettings->site_description ?: 'Mitra transformasi digital terkemuka yang menghadirkan solusi perangkat lunak skala enterprise terpercaya, berkinerja tinggi, dan adaptif untuk percepatan pertumbuhan bisnis Anda.' }}</p>
          </div>
          <div class="md:col-span-3 flex flex-col">
            <h4 class="font-category-eyebrow text-category-eyebrow uppercase text-secondary-container mb-space-md">Navigasi</h4>
            <ul class="flex flex-col gap-space-sm font-body-sm text-body-sm">
              @foreach ($navItems as $item)
                <li class="flex">
                  <a class="text-surface-container-high hover:text-secondary-container transition-colors" href="{{ url($item->url) }}" target="{{ $item->target }}" @if ($item->target === '_blank') rel="noopener noreferrer" @endif>{{ $item->label }}</a>
                </li>
              @endforeach
            </ul>
          </div>
          <div class="md:col-span-4 flex flex-col">
            <h4 class="font-category-eyebrow text-category-eyebrow uppercase text-secondary-container mb-space-md">Kontak &amp; Kantor</h4>
            <div class="flex flex-col gap-space-md font-body-sm text-body-sm text-surface-container-high">
              <div>
                <strong class="text-on-primary font-bold"><span class="material-symbols-outlined footer-contact-icon" aria-hidden="true">apartment</span><span>Head Office</span></strong>
                <div class="footer-contact-row">
                  <span class="material-symbols-outlined footer-contact-icon" aria-hidden="true">location_on</span>
                  <address class="not-italic">{!! nl2br(e($siteSettings->office_address ?: "Graha Mangatur II\nJl. Kapten Maulana Lubis No. 9\nMedan, Sumatera Utara")) !!}</address>
                </div>
                <a class="footer-contact-link" href="tel:{{ preg_replace('/\D+/', '', $siteSettings->contact_phone ?: '+626130002772') }}"><span class="material-symbols-outlined footer-contact-icon" aria-hidden="true">call</span><span>{{ $siteSettings->contact_phone ?: '+6261 30002772' }}</span></a>
                <a class="footer-contact-link" href="mailto:{{ $siteSettings->contact_email ?: 'info@durioindigo.co.id' }}"><span class="material-symbols-outlined footer-contact-icon" aria-hidden="true">mail</span><span>{{ $siteSettings->contact_email ?: 'info@durioindigo.co.id' }}</span></a>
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
          <p class="font-body-sm text-body-sm text-surface-container-high">{{ $siteSettings->footer_text ?: '© 2026 PT. Durio Indigo. Hak Cipta Dilindungi Undang-Undang.' }}</p>
          <p class="font-label-sm text-label-sm font-bold tracking-widest text-secondary-container uppercase">EST. 2010 • MEDAN, INDONESIA</p>
        </div>
      </div>
    </footer>
  </body>
</html>
