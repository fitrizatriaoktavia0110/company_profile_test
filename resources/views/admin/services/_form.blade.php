<x-admin.input name="title" label="Judul" :value="$service->title" required />
<x-admin.input name="slug" label="Slug (kosongkan untuk auto)" :value="$service->slug" />
<div class="md:col-span-2">
    <x-admin.textarea name="short_description" label="Deskripsi Singkat" :value="$service->short_description" />
</div>
<div class="md:col-span-2">
    <x-admin.textarea name="description" label="Deskripsi Lengkap" :value="$service->description" />
</div>
<div class="md:col-span-2">
    <x-admin.icon-picker name="icon" label="Icon Layanan" :value="$service->icon" />
</div>
<x-admin.file name="thumbnail" label="Thumbnail" :current="$service->thumbnail" />
<x-admin.input name="sort_order" label="Urutan" type="number" :value="$service->sort_order ?? 0" />
<x-admin.checkbox name="is_featured" label="Unggulan" :checked="$service->is_featured" />
<x-admin.checkbox name="is_active" label="Aktif" :checked="$service->exists ? $service->is_active : true" />
