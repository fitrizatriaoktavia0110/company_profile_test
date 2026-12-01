<x-admin.input name="section_key" label="Key Section" :value="$section->section_key" required placeholder="hero, about, cta..." />
<x-admin.input name="title" label="Judul" :value="$section->title" />
<x-admin.input name="subtitle" label="Subjudul" :value="$section->subtitle" />
<x-admin.textarea name="content" label="Konten" :value="$section->content" />
<x-admin.file name="media_url" label="Media (gambar/video)" :current="$section->media_url" />
<x-admin.input name="button_text" label="Teks Tombol" :value="$section->button_text" />
<x-admin.input name="button_url" label="URL Tombol" :value="$section->button_url" />
<x-admin.input name="sort_order" label="Urutan" type="number" :value="$section->sort_order ?? 0" />
<x-admin.checkbox name="is_active" label="Aktif" :checked="$section->exists ? $section->is_active : true" />
