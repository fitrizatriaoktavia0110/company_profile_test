@php
    $paragraphs = array_values(array_filter(preg_split('/\r?\n\s*\r?\n/', trim($section->content ?? ''))));
@endphp
<section class="w-full bg-[#0B0F14] text-white pb-space-2xl overflow-hidden relative" data-section="csr" data-layout="{{ $section->extra_data['layout_variant'] ?? 'default' }}">
  <div class="max-w-[1440px] mx-auto px-margin">
    <div class="mb-space-xl">
      <span class="font-label-md text-label-md text-secondary-container font-bold block mb-space-xs" data-section-subtitle>{{ $section->subtitle ?: 'CSR Program' }}</span>
      <h2 class="font-headline-lg text-headline-lg text-secondary-container font-extrabold tracking-tight" data-section-title>{{ $section->title ?: 'Corporate Social Responsibility' }}</h2>
      <div class="w-16 h-1 bg-secondary-container mt-space-xs"></div>
    </div>
    <div class="ve-csr-body columns-1 lg:columns-2 gap-x-gutter">
      @foreach ($paragraphs as $paragraph)
        <p class="font-body-sm text-body-sm text-white leading-relaxed mb-space-md break-inside-avoid">{{ $paragraph }}</p>
      @endforeach
    </div>
  </div>
</section>
