<section class="w-full bg-primary-container text-on-primary py-space-xl" data-section="cta" data-layout="{{ $section->extra_data['layout_variant'] ?? 'default' }}">
  <div class="max-w-[1440px] mx-auto px-margin flex flex-col md:flex-row items-center justify-between gap-space-lg ve-row">
    <div class="flex flex-col">
      <h3 class="font-headline-lg text-headline-lg font-bold text-white tracking-tight" data-section-title>{{ $section->title ?: 'Punya ide aplikasi? Mari diskusikan.' }}</h3>
      <p class="font-body-md text-body-md text-surface-container-high mt-space-xs" data-section-subtitle>{{ $section->subtitle ?: 'Wujudkan transformasi digital enterprise Anda bersama tim rekayasa teknologi Durio Indigo.' }}</p>
    </div>
    <div class="shrink-0">
      <a class="inline-flex items-center justify-center px-space-xl py-space-md bg-secondary-container hover:bg-secondary-fixed-dim text-primary-container font-label-md text-label-md font-bold uppercase rounded-lg shadow-[0px_4px_0px_#C9A100] transition-all transform hover:-translate-y-0.5" href="{{ url($section->button_url ?: '/kontak') }}" data-section-button>{{ $section->button_text ?: 'Hubungi Kami' }}</a>
    </div>
  </div>
</section>
