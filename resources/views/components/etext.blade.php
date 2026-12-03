<span @if ($page) data-e="text:{{ $page->id }}:{{ $k }}" @endif>{{ $page ? (\App\Models\PageText::valueFor($page->id, $k) ?? $slot) : $slot }}</span>
