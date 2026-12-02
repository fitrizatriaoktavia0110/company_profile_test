@php
    $paragraphs = array_values(array_filter(preg_split('/\r?\n\s*\r?\n/', trim($section->content ?? ''))));
    $vision = $paragraphs[0] ?? '';
    $missions = array_slice($paragraphs, 1);
@endphp
<section class="relative w-full bg-[#131835] text-on-primary py-space-2xl overflow-hidden" data-section="visi-misi" data-layout="{{ $section->extra_data['layout_variant'] ?? 'default' }}">
  <!-- Subtle Sky Blue Arch in Top Right Corner -->
  <div class="absolute -top-32 -right-32 w-96 h-96 rounded-pill bg-linear-to-bl from-tertiary-fixed-dim/20 to-transparent blur-2xl pointer-events-none"></div>
  <div class="absolute top-0 right-0 w-80 h-80 rounded-bl-pill bg-tertiary-fixed-dim/5 pointer-events-none"></div>
  <div class="max-w-[1440px] mx-auto px-margin relative z-10">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter ve-vm-grid">
      <!-- Kolom Kiri: Visi -->
      <div class="lg:col-span-5 flex flex-col pr-0 lg:pr-space-lg">
        <div class="flex items-center gap-space-sm mb-space-sm">
          <span class="w-8 h-1 bg-secondary-container"></span>
          <span class="font-category-eyebrow text-category-eyebrow uppercase text-secondary-container tracking-widest font-extrabold" data-section-title>{{ $section->title ?: 'Landasan Strategis' }}</span>
        </div>
        <h2 class="font-headline-lg text-headline-lg font-bold text-white mb-space-md">Visi</h2>
        <p class="font-body-lg text-body-lg text-surface-container-high leading-relaxed">{{ $vision }}</p>
      </div>
      <!-- Kolom Kanan: Misi -->
      <div class="lg:col-span-7 flex flex-col">
        <div class="flex items-center gap-space-sm mb-space-sm">
          <span class="w-8 h-1 bg-secondary-container"></span>
          <span class="font-category-eyebrow text-category-eyebrow uppercase text-secondary-container tracking-widest font-extrabold" data-section-subtitle>{{ $section->subtitle ?: 'Komitmen Utama' }}</span>
        </div>
        <h2 class="font-headline-lg text-headline-lg font-bold text-white mb-space-lg">Misi</h2>
        <div class="flex flex-col gap-space-lg">
          @foreach ($missions as $i => $mission)
            <div class="flex items-start gap-space-lg">
              <span class="font-display-xl text-display-xl text-white font-extrabold leading-none select-none min-w-[48px]">{{ $i + 1 }}</span>
              <p class="font-body-md text-body-md text-surface-container-high leading-relaxed pt-1">{{ $mission }}</p>
            </div>
          @endforeach
        </div>
      </div>
    </div>
  </div>
</section>
