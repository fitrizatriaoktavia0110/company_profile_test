@props(['name', 'label' => null, 'options' => [], 'selected' => null, 'placeholder' => null, 'required' => false])

<div class="flex flex-col gap-space-xs">
    @if ($label)
        <label class="font-label-md text-label-md font-bold text-primary" for="{{ $name }}">{{ $label }}</label>
    @endif
    <select id="{{ $name }}" name="{{ $name }}" @if ($required) required @endif
        {{ $attributes->merge(['class' => 'w-full rounded-lg border border-outline/40 bg-surface-container-lowest px-space-md py-space-md font-body-md text-body-md text-on-surface outline-none focus:border-primary focus:ring-2 focus:ring-primary/10']) }}>
        @if ($placeholder)
            <option value="">{{ $placeholder }}</option>
        @endif
        @foreach ($options as $optionValue => $optionLabel)
            <option value="{{ $optionValue }}" @selected((string) old($name, $selected) === (string) $optionValue)>{{ $optionLabel }}</option>
        @endforeach
    </select>
    @error($name)
        <span class="font-body-sm text-body-sm" style="color: #B91C1C;">{{ $message }}</span>
    @enderror
</div>
