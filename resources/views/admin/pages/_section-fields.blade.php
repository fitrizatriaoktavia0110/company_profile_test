<x-admin.input name="section_key" label="Key Section" :value="$section->section_key" required placeholder="hero, about, cta..." />
<x-admin.input name="title" label="Judul" :value="$section->title" />
<x-admin.input name="subtitle" label="Subjudul" :value="$section->subtitle" />
<x-admin.textarea name="content" label="Konten" :value="$section->content" />
<x-admin.file name="media_url" label="Media (gambar/video)" :current="$section->media_url" />
<x-admin.input name="button_text" label="Teks Tombol" :value="$section->button_text" />
<x-admin.input name="button_url" label="URL Tombol" :value="$section->button_url" />
<x-admin.input name="sort_order" label="Urutan" type="number" :value="$section->sort_order ?? 0" />
<x-admin.checkbox name="is_active" label="Aktif" :checked="$section->exists ? $section->is_active : true" />
<div class="flex flex-col gap-space-xs">
    <label class="font-label-md text-label-md font-bold text-primary" for="layout_variant">Layout Variant</label>
    <select id="layout_variant" name="extra_data[layout_variant]"
        class="w-full rounded-lg border border-outline/40 bg-surface-container-lowest px-space-md py-space-md font-body-md text-body-md text-on-surface outline-none focus:border-primary focus:ring-2 focus:ring-primary/10">
        @foreach (['default' => 'Default', 'image-left' => 'Gambar Kiri', 'image-right' => 'Gambar Kanan', 'centered' => 'Tengah', 'grid-2' => 'Grid 2 Kolom', 'grid-3' => 'Grid 3 Kolom'] as $layoutValue => $layoutLabel)
            <option value="{{ $layoutValue }}" @selected(($section->extra_data['layout_variant'] ?? 'default') === $layoutValue)>{{ $layoutLabel }}</option>
        @endforeach
    </select>
</div>
<div class="md:col-span-2">
    <x-admin.icon-picker name="extra_data[icon]" label="Icon Section" :value="$section->extra_data['icon'] ?? null" />
</div>
