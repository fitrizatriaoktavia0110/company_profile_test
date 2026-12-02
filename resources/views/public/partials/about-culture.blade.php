@php
    $pillars = collect(preg_split('/\r?\n/', trim($section->content ?? '')))
        ->filter()
        ->map(function ($line) {
            [$title, $text] = array_pad(explode('|', $line, 2), 2, '');

            return ['title' => trim($title), 'text' => trim($text)];
        });
@endphp
<section class="w-full bg-[#0B0F14] text-white py-space-2xl overflow-hidden relative" data-section="culture" data-layout="{{ $section->extra_data['layout_variant'] ?? 'default' }}">
  <div class="max-w-[1440px] mx-auto px-margin">
    <!-- Judul Putih Kiri Atas -->
    <div class="mb-space-2xl">
      <h2 class="font-headline-lg text-headline-lg text-white font-extrabold tracking-tight" data-section-title>{{ $section->title ?: 'Corporate Culture' }}</h2>
      <div class="w-16 h-1 bg-secondary-container mt-space-xs"></div>
    </div>
    <!-- Grid Asimetris dengan Ilustrasi Roket di Tengah -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter items-center relative">
      <!-- KIRI ILUSTRASI (3 Nilai) -->
      <div class="lg:col-span-4 flex flex-col justify-between h-full space-y-space-xl ve-culture-col">
        @foreach ($pillars->take(3) as $pillar)
          <div class="flex flex-col">
            <h3 class="font-headline-md text-headline-md text-white font-bold mb-space-xs">{{ $pillar['title'] }}</h3>
            <p class="font-body-sm text-body-sm text-surface-container-high leading-relaxed">{{ $pillar['text'] }}</p>
          </div>
        @endforeach
      </div>
      <!-- TENGAH: ILUSTRASI ROKET & PLANET BERCINCIN BESAR -->
      <div class="lg:col-span-4 flex flex-col items-center justify-center my-space-xl lg:my-0 ve-culture-planet">
        <div class="relative w-full max-w-[380px] flex items-center justify-center p-space-sm">
          <img alt="ilustrasi roket dan planet bercincin besar" class="w-full h-auto object-contain" src="{{ asset('assets/images/planet.png') }}">
        </div>
      </div>
      <!-- KANAN ILUSTRASI (4 Nilai) -->
      <div class="lg:col-span-4 flex flex-col justify-between h-full space-y-space-lg ve-culture-col">
        @foreach ($pillars->slice(3) as $pillar)
          <div class="flex flex-col">
            <h3 class="font-headline-md text-headline-md text-white font-bold mb-space-xs">{{ $pillar['title'] }}</h3>
            <p class="font-body-sm text-body-sm text-surface-container-high leading-relaxed">{{ $pillar['text'] }}</p>
          </div>
        @endforeach
      </div>
    </div>
  </div>
</section>
