<x-admin.input name="title" label="Judul" :value="$career->title" required />
<x-admin.input name="slug" label="Slug (kosongkan untuk auto)" :value="$career->slug" />
<x-admin.input name="department" label="Departemen" :value="$career->department" />
<x-admin.input name="location" label="Lokasi" :value="$career->location" required />
<x-admin.select name="employment_type" label="Tipe" :options="array_combine(['Full-time', 'Part-time', 'Contract', 'Internship', 'Freelance'], ['Full-time', 'Part-time', 'Contract', 'Internship', 'Freelance'])" :selected="$career->employment_type ?? 'Full-time'" />
<x-admin.input name="salary_range" label="Rentang Gaji" :value="$career->salary_range" />
<div class="md:col-span-2">
    <x-admin.textarea name="description" label="Deskripsi" :value="$career->description" required />
</div>
<div class="md:col-span-2">
    <x-admin.textarea name="requirements" label="Persyaratan" :value="$career->requirements" required />
</div>
<div class="md:col-span-2">
    <x-admin.textarea name="benefits" label="Benefit" :value="$career->benefits" />
</div>
<x-admin.input name="application_email" label="Email Lamaran" type="email" :value="$career->application_email" />
<x-admin.input name="application_url" label="URL Lamaran" type="url" :value="$career->application_url" />
<x-admin.input name="deadline" label="Deadline" type="date" :value="$career->deadline?->format('Y-m-d')" />
<x-admin.checkbox name="is_active" label="Aktif" :checked="$career->exists ? $career->is_active : true" />
