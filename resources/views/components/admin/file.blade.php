@props(['name', 'label', 'current' => null])

<div class="flex flex-col gap-space-xs">
    <label class="font-label-md text-label-md font-bold text-primary" for="{{ $name }}">{{ $label }}</label>
    <input id="{{ $name }}" name="{{ $name }}" type="file" accept="image/*"
        {{ $attributes->merge(['class' => 'w-full rounded-lg border border-outline/40 bg-surface-container-lowest px-space-md py-space-sm font-body-sm text-body-sm text-on-surface']) }}>
    @if ($current)
        <a class="font-body-sm text-body-sm text-primary underline" href="{{ asset('storage/'.$current) }}" target="_blank">Lihat file saat ini</a>
    @endif
    @error($name)
        <span class="font-body-sm text-body-sm" style="color: #B91C1C;">{{ $message }}</span>
    @enderror
</div>
