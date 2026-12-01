@props(['name', 'label' => null, 'value' => null, 'rows' => 4, 'required' => false])

<div class="flex flex-col gap-space-xs">
    @if ($label)
        <label class="font-label-md text-label-md font-bold text-primary" for="{{ $name }}">{{ $label }}</label>
    @endif
    <textarea id="{{ $name }}" name="{{ $name }}" rows="{{ $rows }}" @if ($required) required @endif
        {{ $attributes->merge(['class' => 'w-full resize-y rounded-lg border border-outline/40 bg-surface-container-lowest px-space-md py-space-md font-body-md text-body-md text-on-surface outline-none focus:border-primary focus:ring-2 focus:ring-primary/10']) }}>{{ old($name, $value) }}</textarea>
    @error($name)
        <span class="font-body-sm text-body-sm" style="color: #B91C1C;">{{ $message }}</span>
    @enderror
</div>
