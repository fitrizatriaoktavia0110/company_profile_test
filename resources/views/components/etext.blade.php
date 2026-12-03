<span data-e="text:{{ $page->id }}:{{ $k }}">{{ \App\Models\PageText::valueFor($page->id, $k) ?? $slot }}</span>
