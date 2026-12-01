@props(['name', 'label', 'checked' => false])

<label class="inline-flex items-center gap-space-sm font-body-md text-body-md text-on-surface">
    <input name="{{ $name }}" type="checkbox" value="1" @checked(old($name, $checked)) class="rounded border-outline/40 text-primary">
    {{ $label }}
</label>
