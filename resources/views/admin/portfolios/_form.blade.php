<x-admin.input name="title" label="Judul" :value="$portfolio->title" required />
<x-admin.input name="slug" label="Slug (kosongkan untuk auto)" :value="$portfolio->slug" />
<x-admin.select name="service_id" label="Layanan" :options="$services" :selected="$portfolio->service_id" placeholder="— Pilih Layanan —" />
<x-admin.input name="client_name" label="Nama Klien" :value="$portfolio->client_name" />
<x-admin.input name="category" label="Kategori" :value="$portfolio->category" />
<div class="md:col-span-2">
    <x-admin.textarea name="summary" label="Ringkasan" :value="$portfolio->summary" />
</div>
<div class="md:col-span-2">
    <x-admin.textarea name="description" label="Deskripsi Lengkap" :value="$portfolio->description" />
</div>
<x-admin.file name="thumbnail" label="Thumbnail" :current="$portfolio->thumbnail" />
<x-admin.input name="project_url" label="URL Proyek" type="url" :value="$portfolio->project_url" />
<x-admin.input name="completion_date" label="Tanggal Selesai" type="date" :value="$portfolio->completion_date?->format('Y-m-d')" />
<x-admin.input name="sort_order" label="Urutan" type="number" :value="$portfolio->sort_order ?? 0" />
<x-admin.checkbox name="is_featured" label="Unggulan" :checked="$portfolio->is_featured" />
<x-admin.checkbox name="is_active" label="Aktif" :checked="$portfolio->exists ? $portfolio->is_active : true" />
