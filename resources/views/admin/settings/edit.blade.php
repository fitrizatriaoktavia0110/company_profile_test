@extends('layouts.admin')

@section('title', 'Pengaturan Situs')
@section('heading', 'Pengaturan Situs')

@section('content')
    @php $social = $settings->social_links ?? []; @endphp
    <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" class="flex flex-col gap-space-md">
        @csrf
        @method('PUT')

        <div class="rounded-2xl bg-surface-container-lowest p-space-xl shadow-xs grid grid-cols-1 md:grid-cols-2 gap-space-md">
            <h2 class="md:col-span-2 font-headline-md text-headline-md font-bold text-primary">Identitas Situs</h2>
            <x-admin.input name="site_name" label="Nama Situs" :value="$settings->site_name" required />
            <x-admin.input name="site_tagline" label="Tagline" :value="$settings->site_tagline" />
            <div class="md:col-span-2">
                <x-admin.textarea name="site_description" label="Deskripsi" :value="$settings->site_description" />
            </div>
            <x-admin.file name="logo_light" label="Logo (Light)" :current="$settings->logo_light" />
            <x-admin.file name="logo_dark" label="Logo (Dark)" :current="$settings->logo_dark" />
            <x-admin.file name="favicon" label="Favicon" :current="$settings->favicon" />
            <x-admin.input name="footer_text" label="Teks Footer" :value="$settings->footer_text" />
        </div>

        <div class="rounded-2xl bg-surface-container-lowest p-space-xl shadow-xs grid grid-cols-1 md:grid-cols-2 gap-space-md">
            <h2 class="md:col-span-2 font-headline-md text-headline-md font-bold text-primary">Tampilan</h2>
            <x-admin.input name="primary_color" label="Warna Primary" type="color" :value="$settings->primary_color" />
            <x-admin.input name="secondary_color" label="Warna Secondary" type="color" :value="$settings->secondary_color" />
            <x-admin.input name="background_color" label="Warna Background" type="color" :value="$settings->background_color" />
            <p class="md:col-span-2 font-body-sm text-body-sm text-on-surface-variant">Warna default perusahaan: Primary #2c3364, Secondary #efd071, Background #ffffff. Perubahan warna langsung berlaku di situs publik setelah disimpan.</p>
            <x-admin.input name="font_heading" label="Font Heading" :value="$settings->font_heading" placeholder="Plus Jakarta Sans" />
            <x-admin.input name="font_body" label="Font Body" :value="$settings->font_body" placeholder="Plus Jakarta Sans" />
            <x-admin.select name="border_radius" label="Gaya Sudut (Border Radius)" :selected="$settings->border_radius ?: 'rounded-md'"
                :options="['sharp' => 'Sharp (tanpa sudut)', 'rounded-md' => 'Rounded MD (sedang)', 'rounded-2xl' => 'Rounded 2XL (sangat bulat)']" />
            <x-admin.select name="header_style" label="Gaya Header" :selected="$settings->header_style ?: 'sticky'"
                :options="['sticky' => 'Sticky (menempel saat scroll)', 'static' => 'Static (ikut ter-scroll)']" />
        </div>

        <div class="rounded-2xl bg-surface-container-lowest p-space-xl shadow-xs grid grid-cols-1 md:grid-cols-2 gap-space-md">
            <h2 class="md:col-span-2 font-headline-md text-headline-md font-bold text-primary">Kontak</h2>
            <x-admin.input name="contact_email" label="Email" type="email" :value="$settings->contact_email" />
            <x-admin.input name="contact_phone" label="Telepon" :value="$settings->contact_phone" />
            <x-admin.input name="whatsapp_number" label="Nomor WhatsApp" :value="$settings->whatsapp_number" />
            <div class="md:col-span-2">
                <x-admin.textarea name="office_address" label="Alamat Kantor" :value="$settings->office_address" />
            </div>
            <div class="md:col-span-2">
                <x-admin.textarea name="google_maps_embed" label="Google Maps Embed URL" :value="$settings->google_maps_embed" />
            </div>
        </div>

        <div class="rounded-2xl bg-surface-container-lowest p-space-xl shadow-xs grid grid-cols-1 md:grid-cols-2 gap-space-md">
            <h2 class="md:col-span-2 font-headline-md text-headline-md font-bold text-primary">Media Sosial</h2>
            <x-admin.input name="social_instagram" label="Instagram" :value="$social['instagram'] ?? null" placeholder="https://instagram.com/..." />
            <x-admin.input name="social_linkedin" label="LinkedIn" :value="$social['linkedin'] ?? null" placeholder="https://linkedin.com/..." />
            <x-admin.input name="social_facebook" label="Facebook" :value="$social['facebook'] ?? null" placeholder="https://facebook.com/..." />
            <x-admin.input name="social_youtube" label="YouTube" :value="$social['youtube'] ?? null" placeholder="https://youtube.com/..." />
        </div>

        <div>
            <button type="submit" class="rounded-lg bg-primary-container px-space-xl py-space-sm font-label-md text-label-md font-bold uppercase text-on-primary">Simpan Pengaturan</button>
        </div>
    </form>
@endsection
