@props(['name', 'label' => 'Icon', 'value' => null])

@php $current = old($name, $value) ?: 'widgets'; @endphp

<div {{ $attributes->class(['flex flex-col gap-space-xs']) }} data-icon-picker>
    <label class="font-label-md text-label-md font-bold text-primary">{{ $label }}</label>
    <input type="hidden" name="{{ $name }}" value="{{ $current }}" data-icon-input>
    <div class="flex items-center gap-space-sm">
        <span class="flex h-10 w-10 shrink-0 items-center justify-center overflow-hidden rounded-lg bg-primary-container text-secondary-container" data-icon-preview>
            <x-icon :name="$current" class="h-6 w-6" />
        </span>
        <input type="text" placeholder="Cari icon (mis. cloud, code)..." data-icon-search
            class="w-full rounded-lg border border-outline/40 bg-surface-container-lowest px-space-md py-space-sm font-body-sm text-body-sm outline-none focus:border-primary focus:ring-2 focus:ring-primary/10">
    </div>
    <div class="grid max-h-48 grid-cols-6 gap-2 overflow-y-auto rounded-lg border border-outline/20 p-space-sm" data-icon-grid>
        @foreach (config('icons') as $key => $meta)
            <button type="button" data-icon-option="{{ $key }}" data-icon-label="{{ strtolower($key.' '.$meta['label']) }}"
                title="{{ $meta['label'] }}" aria-label="Pilih icon {{ $meta['label'] }}"
                class="flex aspect-square w-full items-center justify-center rounded-md border border-outline/20 text-primary transition-colors hover:bg-surface-container">
                <x-icon :name="$key" class="h-5 w-5" />
            </button>
        @endforeach
    </div>
    @error($name)
        <span class="font-body-sm text-body-sm" style="color: #B91C1C;">{{ $message }}</span>
    @enderror
</div>

@once
    <script>
        function initIconPickers() {
            document.querySelectorAll('[data-icon-picker]').forEach(function (picker) {
                if (picker.dataset.iconPickerReady) return;
                picker.dataset.iconPickerReady = '1';
                var input = picker.querySelector('[data-icon-input]');
                var preview = picker.querySelector('[data-icon-preview]');
                var search = picker.querySelector('[data-icon-search]');
                var options = picker.querySelectorAll('[data-icon-option]');

                function markActive() {
                    options.forEach(function (button) {
                        var active = button.dataset.iconOption === input.value;
                        button.classList.toggle('bg-primary-container', active);
                        button.classList.toggle('border-primary-container', active);
                        button.classList.toggle('text-secondary-container', active);
                        button.classList.toggle('text-primary', !active);
                    });
                }

                options.forEach(function (button) {
                    button.addEventListener('click', function () {
                        input.value = button.dataset.iconOption;
                        var svg = button.querySelector('svg');
                        if (svg) preview.innerHTML = svg.outerHTML;
                        input.dispatchEvent(new Event('input', { bubbles: true }));
                        markActive();
                    });
                });

                search.addEventListener('input', function () {
                    var query = search.value.toLowerCase();
                    options.forEach(function (button) {
                        button.hidden = !button.dataset.iconLabel.includes(query);
                    });
                });

                markActive();
            });
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initIconPickers);
        } else {
            initIconPickers();
        }
    </script>
@endonce
