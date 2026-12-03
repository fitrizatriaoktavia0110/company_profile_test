@extends('layouts.admin')

@section('title', 'Visual Editor')
@section('heading', 'Visual Layout & Element Editor')

@section('content')
    @if ($errors->any())
        <div class="mb-space-md rounded-lg px-space-md py-space-sm font-body-sm text-body-sm" style="background:#FEF2F2;color:#B91C1C;">
            {{ $errors->first() }}
        </div>
    @endif

    <form id="ve-form" method="POST" action="{{ route('admin.visual-editor.save') }}" class="grid grid-cols-1 xl:grid-cols-[420px_minmax(0,1fr)] gap-space-md items-start">
        @csrf
        <input type="hidden" name="page_id" value="{{ $page?->id }}">

        <div class="flex max-h-[calc(100vh-150px)] flex-col gap-space-md overflow-y-auto pr-1">
            <div class="rounded-2xl bg-surface-container-lowest p-space-md shadow-xs">
                <h2 class="font-headline-sm text-headline-sm font-bold text-primary">Pilih Halaman</h2>
                <div class="mt-space-sm flex flex-wrap gap-space-xs">
                    @foreach ($pages as $p)
                        <a href="{{ route('admin.visual-editor.index', ['page' => $p->slug]) }}"
                            class="rounded-lg px-space-md py-space-xs font-label-sm text-label-sm font-bold {{ $page?->id === $p->id ? 'bg-primary-container text-secondary-container' : 'bg-surface-container text-primary' }}">
                            {{ $p->title }}
                        </a>
                    @endforeach
                </div>
            </div>

            <div class="rounded-2xl bg-surface-container-lowest p-space-md shadow-xs grid grid-cols-2 gap-space-sm">
                <h2 class="col-span-2 font-headline-sm text-headline-sm font-bold text-primary">Tema Global</h2>
                <x-admin.input name="primary_color" label="Primary" type="color" :value="$settings->primary_color ?: '#2c3364'" data-live-color="primary" />
                <x-admin.input name="secondary_color" label="Secondary" type="color" :value="$settings->secondary_color ?: '#efd071'" data-live-color="secondary" />
                <x-admin.input name="background_color" label="Background" type="color" :value="$settings->background_color ?: '#ffffff'" data-live-color="background" />
                <div class="flex flex-col gap-space-xs">
                    <label class="font-label-md text-label-md font-bold text-primary" for="border_radius">Gaya Sudut</label>
                    <select id="border_radius" name="border_radius" data-live-radius
                        class="w-full rounded-lg border border-outline/40 bg-surface-container-lowest px-space-md py-space-sm font-body-sm text-body-sm outline-none focus:border-primary">
                        @foreach (['sharp' => 'Sharp', 'rounded-md' => 'Rounded MD', 'rounded-2xl' => 'Rounded 2XL'] as $radiusValue => $radiusLabel)
                            <option value="{{ $radiusValue }}" @selected(($settings->border_radius ?: 'rounded-md') === $radiusValue)>{{ $radiusLabel }}</option>
                        @endforeach
                    </select>
                </div>
                <x-admin.input name="font_heading" label="Font Heading" :value="$settings->font_heading ?: 'Plus Jakarta Sans'" data-live-font="heading" />
                <x-admin.input name="font_body" label="Font Body" :value="$settings->font_body ?: 'Plus Jakarta Sans'" data-live-font="body" />
                <div class="flex flex-col gap-space-xs">
                    <label class="font-label-md text-label-md font-bold text-primary" for="header_style">Gaya Header</label>
                    <select id="header_style" name="header_style" data-live-header
                        class="w-full rounded-lg border border-outline/40 bg-surface-container-lowest px-space-md py-space-sm font-body-sm text-body-sm outline-none focus:border-primary">
                        @foreach (['sticky' => 'Sticky', 'static' => 'Static'] as $headerValue => $headerLabel)
                            <option value="{{ $headerValue }}" @selected(($settings->header_style ?: 'sticky') === $headerValue)>{{ $headerLabel }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            @forelse ($page?->sections ?? [] as $i => $section)
                <div class="rounded-2xl bg-surface-container-lowest p-space-md shadow-xs" data-ve-card="{{ $section->section_key }}">
                    <input type="hidden" name="sections[{{ $i }}][id]" value="{{ $section->id }}">
                    <div class="mb-space-sm flex items-center justify-between gap-space-sm">
                        <h3 class="font-label-md text-label-md font-bold uppercase tracking-wide text-primary">{{ $section->section_key }}</h3>
                        <label class="inline-flex items-center gap-space-xs font-body-sm text-body-sm">
                            <input type="checkbox" name="sections[{{ $i }}][is_active]" value="1"
                                data-live-field="active" data-section-key="{{ $section->section_key }}"
                                @checked($section->is_active) class="rounded border-outline/40 text-primary">
                            Aktif
                        </label>
                    </div>
                    <div class="grid grid-cols-2 gap-space-sm">
                        <x-admin.input name="sections[{{ $i }}][title]" label="Judul" :value="$section->title"
                            data-live-field="title" data-section-key="{{ $section->section_key }}" />
                        <x-admin.input name="sections[{{ $i }}][subtitle]" label="Subjudul" :value="$section->subtitle"
                            data-live-field="subtitle" data-section-key="{{ $section->section_key }}" />
                        <x-admin.input name="sections[{{ $i }}][button_text]" label="Teks Tombol" :value="$section->button_text"
                            data-live-field="button_text" data-section-key="{{ $section->section_key }}" />
                        <x-admin.input name="sections[{{ $i }}][button_url]" label="URL Tombol" :value="$section->button_url" />
                        <x-admin.input name="sections[{{ $i }}][sort_order]" label="Urutan" type="number" :value="$section->sort_order"
                            data-live-field="order" data-section-key="{{ $section->section_key }}" />
                        <div class="flex flex-col gap-space-xs">
                            <label class="font-label-md text-label-md font-bold text-primary" for="layout_{{ $section->id }}">Layout</label>
                            <select id="layout_{{ $section->id }}" name="sections[{{ $i }}][layout_variant]"
                                data-live-field="layout" data-section-key="{{ $section->section_key }}"
                                class="w-full rounded-lg border border-outline/40 bg-surface-container-lowest px-space-sm py-space-sm font-body-sm text-body-sm outline-none focus:border-primary">
                                @foreach (['default' => 'Default', 'image-left' => 'Gambar Kiri', 'image-right' => 'Gambar Kanan', 'centered' => 'Tengah', 'grid-2' => 'Grid 2', 'grid-3' => 'Grid 3'] as $layoutValue => $layoutLabel)
                                    <option value="{{ $layoutValue }}" @selected(($section->extra_data['layout_variant'] ?? 'default') === $layoutValue)>{{ $layoutLabel }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="mt-space-sm">
                        <x-admin.icon-picker name="sections[{{ $i }}][icon]" label="Icon Section" :value="$section->extra_data['icon'] ?? null" data-ve-icon="{{ $section->section_key }}" />
                    </div>
                </div>
            @empty
                <div class="rounded-2xl bg-surface-container-lowest p-space-md shadow-xs font-body-sm text-body-sm text-on-surface-variant">
                    Halaman ini belum memiliki section. Tambahkan lewat menu Halaman.
                </div>
            @endforelse

            <button type="submit" class="sticky bottom-0 rounded-xl bg-primary-container px-space-md py-space-md font-label-md text-label-md font-bold uppercase text-on-primary shadow-lg">
                Simpan Perubahan Tata Letak
            </button>
        </div>

        <div class="overflow-hidden rounded-2xl bg-surface-container-lowest shadow-xs">
            <div class="flex items-center justify-between gap-space-sm border-b border-outline/20 px-space-md py-space-sm">
                <div class="inline-flex rounded-lg bg-surface-container p-1">
                    <button type="button" data-ve-view="desktop" class="rounded-md px-space-md py-space-xs font-label-sm text-label-sm font-bold bg-primary-container text-secondary-container">Desktop</button>
                    <button type="button" data-ve-view="mobile" class="rounded-md px-space-md py-space-xs font-label-sm text-label-sm font-bold text-primary">Mobile</button>
                </div>
                <span class="hidden font-body-sm text-body-sm text-on-surface-variant lg:inline">Klik section untuk memilih. Teks bergaris putus-putus kuning: dobel-klik untuk edit, Enter simpan. Klik gambar/visual bergaris hijau untuk mengganti gambar.</span>
                <div class="flex shrink-0 items-center gap-space-md">
                    <button type="button" id="ve-reset-media" class="font-label-sm text-label-sm font-bold text-on-surface-variant underline">Reset Gambar</button>
                    <button type="button" id="ve-reload" class="font-label-sm text-label-sm font-bold text-primary underline">Muat Ulang Preview</button>
                </div>
            </div>
            <iframe id="ve-preview" src="{{ $previewUrl }}" title="Live preview" class="block h-[75vh] w-full bg-white transition-all"></iframe>
            <input type="file" id="ve-media-input" accept="image/jpeg,image/png,image/webp,image/gif" class="hidden">
        </div>
    </form>

    <script>
        (function () {
            var form = document.getElementById('ve-form');
            var frame = document.getElementById('ve-preview');
            var doc = null;
            var radiusNames = ['xs', 'sm', 'md', 'lg', 'xl', '2xl', '3xl'];
            var radiusScales = {
                sharp: ['0rem', '0rem', '0rem', '0rem', '0rem', '0rem', '0rem'],
                'rounded-md': ['0.125rem', '0.25rem', '0.375rem', '0.5rem', '0.75rem', '1rem', '1.5rem'],
                'rounded-2xl': ['0.375rem', '0.5rem', '0.75rem', '1rem', '1.5rem', '2rem', '2.5rem']
            };

            function sectionEl(key) {
                return doc ? doc.querySelector('[data-section="' + key + '"]') : null;
            }

            function cardFor(key) {
                return form.querySelector('[data-ve-card="' + key + '"]');
            }

            function highlightCard(key) {
                form.querySelectorAll('[data-ve-card]').forEach(function (card) {
                    var on = card.dataset.veCard === key;
                    card.style.outline = on ? '2px solid #2c3364' : '';
                    card.style.outlineOffset = on ? '-2px' : '';
                });
            }

            function selectSection(key, opts) {
                opts = opts || {};
                var el = sectionEl(key);
                if (!el) return;
                doc.querySelectorAll('[data-section].ve-selected').forEach(function (node) {
                    node.classList.remove('ve-selected');
                });
                el.classList.add('ve-selected');
                highlightCard(key);
                if (opts.scrollForm) {
                    var card = cardFor(key);
                    if (card) card.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                }
                if (opts.focusField) {
                    var input = form.querySelector('[data-live-field="title"][data-section-key="' + key + '"]');
                    if (input) input.focus({ preventScroll: true });
                }
                if (opts.scrollPreview !== false) {
                    el.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            }

            var editableNodes = [
                ['data-section-title', 'title'],
                ['data-section-subtitle', 'subtitle'],
                ['data-section-button', 'button_text']
            ];

            function editableTarget(node) {
                for (var i = 0; i < editableNodes.length; i++) {
                    var hit = node.closest('[' + editableNodes[i][0] + ']');
                    if (hit) return { node: hit, field: editableNodes[i][1] };
                }
                return null;
            }

            function startInlineEdit(node, key, field) {
                if (node.isContentEditable) return;
                var input = form.querySelector('[data-live-field="' + field + '"][data-section-key="' + key + '"]');
                if (!input) return;
                var original = node.textContent;
                node.contentEditable = 'true';
                node.classList.add('ve-editing');
                node.focus();
                var range = doc.createRange();
                range.selectNodeContents(node);
                var sel = doc.getSelection();
                sel.removeAllRanges();
                sel.addRange(range);

                function onInput() {
                    input.value = node.textContent;
                }
                function onKey(event) {
                    if (event.key === 'Enter' && !event.shiftKey) {
                        event.preventDefault();
                        node.blur();
                    } else if (event.key === 'Escape') {
                        event.preventDefault();
                        node.textContent = original;
                        node.blur();
                    }
                }
                function cleanup() {
                    node.removeEventListener('input', onInput);
                    node.removeEventListener('keydown', onKey);
                    node.removeEventListener('blur', cleanup);
                    node.contentEditable = 'false';
                    node.classList.remove('ve-editing');
                    input.value = node.textContent;
                    input.dispatchEvent(new Event('input', { bubbles: true }));
                }

                node.addEventListener('input', onInput);
                node.addEventListener('keydown', onKey);
                node.addEventListener('blur', cleanup);
            }

            function onPreviewClick(event) {
                if (event.target.closest('.ve-editing')) return;
                event.preventDefault();
                event.stopPropagation();
                var mediaEl = event.target.closest('[data-media-target]');
                if (mediaEl) { requestMedia(mediaEl.dataset.mediaTarget); return; }
                var section = event.target.closest('[data-section]');
                if (!section) return;
                selectSection(section.dataset.section, { scrollForm: true, focusField: true });
            }

            var mediaInput = document.getElementById('ve-media-input');
            var pendingMediaTarget = null;

            function requestMedia(target) {
                pendingMediaTarget = target;
                mediaInput.value = '';
                mediaInput.click();
            }

            function reloadPreview() {
                if (frame.contentWindow) frame.contentWindow.location.reload();
            }

            mediaInput.addEventListener('change', function () {
                if (!mediaInput.files.length || !pendingMediaTarget) return;
                var body = new FormData();
                body.append('target', pendingMediaTarget);
                body.append('file', mediaInput.files[0]);
                var token = form.querySelector('input[name="_token"]');
                toast('Mengunggah gambar...');
                fetch('{{ route('admin.visual-editor.media') }}', {
                    method: 'POST',
                    headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': token ? token.value : '' },
                    body: body
                }).then(function (res) {
                    if (!res.ok) throw new Error('HTTP ' + res.status);
                    toast('Gambar tersimpan');
                    reloadPreview();
                }).catch(function () {
                    toast('Gagal mengunggah gambar');
                });
            });

            document.getElementById('ve-reset-media').addEventListener('click', function () {
                if (!confirm('Kembalikan semua gambar halaman ini ke default?')) return;
                var token = form.querySelector('input[name="_token"]');
                fetch('{{ route('admin.visual-editor.media.reset') }}', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': token ? token.value : '' },
                    body: JSON.stringify({ page_id: {{ $page?->id ?? 0 }} })
                }).then(function (res) {
                    if (!res.ok) throw new Error('HTTP ' + res.status);
                    toast('Gambar dikembalikan ke default');
                    reloadPreview();
                }).catch(function () {
                    toast('Gagal reset gambar');
                });
            });

            function onPreviewDblClick(event) {
                if (event.target.closest('.ve-editing')) return;
                var hit = editableTarget(event.target);
                if (hit) {
                    var section = hit.node.closest('[data-section]');
                    if (!section) return;
                    event.preventDefault();
                    event.stopPropagation();
                    selectSection(section.dataset.section, { scrollForm: true });
                    startInlineEdit(hit.node, section.dataset.section, hit.field);
                    return;
                }
                var node = event.target.closest('[data-e]');
                if (!node) return;
                event.preventDefault();
                event.stopPropagation();
                startElementEdit(node);
            }

            function toast(message) {
                var el = document.getElementById('ve-toast');
                if (!el) {
                    el = document.createElement('div');
                    el.id = 've-toast';
                    el.style.cssText = 'position:fixed;bottom:24px;right:24px;background:#2c3364;color:#fff;padding:10px 16px;border-radius:8px;font:600 13px/1.4 sans-serif;z-index:9999;opacity:0;transition:opacity .2s';
                    document.body.appendChild(el);
                }
                el.textContent = message;
                el.style.opacity = '1';
                clearTimeout(el._timer);
                el._timer = setTimeout(function () { el.style.opacity = '0'; }, 2000);
            }

            function saveElement(target, value) {
                var token = form.querySelector('input[name="_token"]');
                return fetch('{{ route('admin.visual-editor.element') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': token ? token.value : ''
                    },
                    body: JSON.stringify({ target: target, value: value })
                }).then(function (res) {
                    if (!res.ok) throw new Error('HTTP ' + res.status);
                });
            }

            function startElementEdit(node) {
                if (node.isContentEditable) return;
                var original = node.textContent;
                node.contentEditable = 'true';
                node.classList.add('ve-editing');
                node.focus();
                var range = doc.createRange();
                range.selectNodeContents(node);
                var sel = doc.getSelection();
                sel.removeAllRanges();
                sel.addRange(range);

                function onKey(event) {
                    if (event.key === 'Enter' && !event.shiftKey) {
                        event.preventDefault();
                        node.blur();
                    } else if (event.key === 'Escape') {
                        event.preventDefault();
                        node.textContent = original;
                        node.blur();
                    }
                }
                function onBlur() {
                    node.removeEventListener('keydown', onKey);
                    node.removeEventListener('blur', onBlur);
                    node.contentEditable = 'false';
                    node.classList.remove('ve-editing');
                    var value = node.textContent.trim();
                    if (value === '' || value === original.trim()) {
                        node.textContent = value === '' ? original : value;
                        return;
                    }
                    node.textContent = value;
                    saveElement(node.dataset.e, value)
                        .then(function () { toast('Tersimpan'); })
                        .catch(function () { node.textContent = original; toast('Gagal menyimpan'); });
                }

                node.addEventListener('keydown', onKey);
                node.addEventListener('blur', onBlur);
            }

            function initEditMode() {
                if (!doc || doc.getElementById('ve-edit-style')) return;
                var style = doc.createElement('style');
                style.id = 've-edit-style';
                style.textContent = [
                    '[data-section]{cursor:pointer;position:relative;}',
                    '[data-section]:hover{outline:2px dashed rgba(44,51,100,.45);outline-offset:-2px;}',
                    '[data-section]:hover::after{content:attr(data-section);position:absolute;top:0;left:0;transform:translateY(-100%);background:#2c3364;color:#fff;font:600 11px/18px sans-serif;padding:0 8px;border-radius:4px 4px 0 0;letter-spacing:.04em;text-transform:uppercase;pointer-events:none;z-index:60;}',
                    '[data-section].ve-selected{outline:3px solid #2c3364;outline-offset:-3px;}',
                    '[data-section] [data-section-title]:hover,[data-section] [data-section-subtitle]:hover,[data-section] [data-section-button]:hover{outline:2px dashed #c9a100;outline-offset:-2px;cursor:text;}',
                    '[data-section] .ve-editing{outline:2px solid #efd071 !important;outline-offset:-2px;cursor:text;background:rgba(239,208,113,.12);}',
                    '[data-e]:hover{outline:2px dashed #c9a100;outline-offset:-2px;cursor:text;}',
                    '[data-e].ve-editing{outline:2px solid #efd071 !important;outline-offset:-2px;cursor:text;background:rgba(239,208,113,.12);}',
                    '[data-media-target]{cursor:pointer;}',
                    '[data-media-target]:hover{outline:3px dashed #4E8F66;outline-offset:-3px;}',
                    '[data-media-target]:hover::after{content:"GANTI GAMBAR";position:absolute;top:8px;left:8px;background:#4E8F66;color:#fff;font:700 10px/20px sans-serif;padding:0 8px;border-radius:4px;letter-spacing:.06em;z-index:70;pointer-events:none;}'
                ].join('');
                doc.head.appendChild(style);
                doc.addEventListener('click', onPreviewClick, true);
                doc.addEventListener('dblclick', onPreviewDblClick, true);
            }

            function syncColors() {
                if (!doc) return;
                var primary = form.querySelector('[data-live-color="primary"]').value;
                var secondary = form.querySelector('[data-live-color="secondary"]').value;
                var background = form.querySelector('[data-live-color="background"]').value;
                var style = doc.documentElement.style;
                style.setProperty('--color-primary', primary);
                style.setProperty('--color-primary-container', primary);
                style.setProperty('--color-secondary-container', secondary);
                style.setProperty('--color-surface', background);
            }

            function ensureFont(font) {
                var id = 've-font-' + font.replace(/\s+/g, '-');
                if (!doc.getElementById(id)) {
                    var link = doc.createElement('link');
                    link.rel = 'stylesheet';
                    link.id = id;
                    link.href = 'https://fonts.googleapis.com/css2?family=' + encodeURIComponent(font) + ':wght@400;600;700;800&display=swap';
                    doc.head.appendChild(link);
                }
            }

            function syncFonts() {
                if (!doc) return;
                var heading = form.querySelector('[data-live-font="heading"]').value || 'Plus Jakarta Sans';
                var body = form.querySelector('[data-live-font="body"]').value || 'Plus Jakarta Sans';
                ensureFont(heading);
                ensureFont(body);
                var style = doc.documentElement.style;
                ['headline-sm', 'headline-md', 'headline-lg', 'display-xl', 'category-eyebrow'].forEach(function (token) {
                    style.setProperty('--font-' + token, "'" + heading + "', sans-serif");
                });
                ['body-sm', 'body-md', 'body-lg', 'label-sm', 'label-md'].forEach(function (token) {
                    style.setProperty('--font-' + token, "'" + body + "', sans-serif");
                });
            }

            function syncRadius() {
                if (!doc) return;
                var scale = radiusScales[form.querySelector('[data-live-radius]').value] || radiusScales['rounded-md'];
                radiusNames.forEach(function (name, i) {
                    doc.documentElement.style.setProperty('--radius-' + name, scale[i]);
                });
            }

            function syncHeader() {
                if (!doc) return;
                var header = doc.querySelector('header');
                if (!header) return;
                var isStatic = form.querySelector('[data-live-header]').value === 'static';
                ['fixed', 'top-0', 'left-0', 'right-0'].forEach(function (cls) { header.classList.toggle(cls, !isStatic); });
                header.classList.toggle('relative', isStatic);
                doc.body.dataset.header = isStatic ? 'static' : 'sticky';
            }

            function applySection(key, field, value) {
                var el = sectionEl(key);
                if (!el) return;
                if (field === 'title' || field === 'subtitle') {
                    var target = el.querySelector('[data-section-' + field + ']');
                    if (target) target.textContent = value;
                } else if (field === 'button_text') {
                    var button = el.querySelector('[data-section-button]');
                    if (button) button.textContent = value;
                } else if (field === 'icon') {
                    var icon = el.querySelector('[data-section-icon]');
                    if (!icon) return;
                    var svg = form.querySelector('[data-icon-option="' + value + '"] svg');
                    icon.innerHTML = svg ? svg.outerHTML : '';
                } else if (field === 'layout') {
                    el.dataset.layout = value;
                } else if (field === 'active') {
                    el.style.display = value ? '' : 'none';
                }
            }

            function orderOf(key) {
                var input = form.querySelector('[data-live-field="order"][data-section-key="' + key + '"]');
                return input ? parseInt(input.value, 10) || 0 : 0;
            }

            function applyOrder() {
                if (!doc) return;
                var parents = [];
                form.querySelectorAll('[data-live-field="order"]').forEach(function (input) {
                    var el = sectionEl(input.dataset.sectionKey);
                    if (el && parents.indexOf(el.parentElement) === -1) parents.push(el.parentElement);
                });
                parents.forEach(function (parent) {
                    var sections = Array.prototype.filter.call(parent.children, function (child) {
                        return child.matches('[data-section]');
                    });
                    if (sections.length < 2) return;
                    sections.sort(function (a, b) { return orderOf(a.dataset.section) - orderOf(b.dataset.section); });
                    sections.forEach(function (el) { parent.appendChild(el); });
                });
            }

            function syncAll() {
                if (!doc) return;
                syncColors();
                syncFonts();
                syncRadius();
                syncHeader();
                form.querySelectorAll('[data-live-field]').forEach(function (el) {
                    if (el.dataset.liveField === 'order') return;
                    applySection(el.dataset.sectionKey, el.dataset.liveField, el.type === 'checkbox' ? el.checked : el.value);
                });
                form.querySelectorAll('[data-ve-icon]').forEach(function (picker) {
                    var input = picker.querySelector('[data-icon-input]');
                    if (input) applySection(picker.dataset.veIcon, 'icon', input.value);
                });
                applyOrder();
            }

            function onFieldChange(event) {
                var target = event.target;
                if (target.matches('[data-live-color]')) return syncColors();
                if (target.matches('[data-live-font]')) return syncFonts();
                if (target.matches('[data-live-radius]')) return syncRadius();
                if (target.matches('[data-live-header]')) return syncHeader();
                var picker = target.closest('[data-ve-icon]');
                if (picker) return applySection(picker.dataset.veIcon, 'icon', target.value);
                if (target.matches('[data-live-field]')) {
                    if (target.dataset.liveField === 'order') return applyOrder();
                    applySection(target.dataset.sectionKey, target.dataset.liveField, target.type === 'checkbox' ? target.checked : target.value);
                }
            }

            form.addEventListener('input', onFieldChange);
            form.addEventListener('change', onFieldChange);

            form.addEventListener('click', function (event) {
                var card = event.target.closest('[data-ve-card]');
                if (!card || event.target.closest('input, select, textarea, button, a')) return;
                selectSection(card.dataset.veCard, { scrollForm: false, scrollPreview: true });
            });

            form.addEventListener('focusin', function (event) {
                var field = event.target.closest('[data-live-field]');
                if (!field || !field.dataset.sectionKey || !doc) return;
                selectSection(field.dataset.sectionKey, { scrollForm: false, scrollPreview: true });
            });

            // Jangan tunggu iframe `load` (gambar berat bisa lama): pasang begitu DOM preview interactive.
            setInterval(function () {
                var next = frame.contentDocument;
                if (!next || (next.readyState !== 'interactive' && next.readyState !== 'complete') || next === doc) return;
                doc = next;
                initEditMode();
                syncAll();
            }, 300);

            document.querySelectorAll('[data-ve-view]').forEach(function (button) {
                button.addEventListener('click', function () {
                    var mobile = button.dataset.veView === 'mobile';
                    frame.style.width = mobile ? '420px' : '100%';
                    frame.style.marginInline = mobile ? 'auto' : '0';
                    document.querySelectorAll('[data-ve-view]').forEach(function (other) {
                        other.classList.toggle('bg-primary-container', other === button);
                        other.classList.toggle('text-secondary-container', other === button);
                        other.classList.toggle('text-primary', other !== button);
                    });
                });
            });

            document.getElementById('ve-reload').addEventListener('click', function () {
                frame.contentWindow.location.reload();
            });
        })();
    </script>
@endsection
