@props(['page' => null, 'k' => '', 'src' => '', 'alt' => ''])
@php $media = $page ? \App\Models\PageMedia::for($page->id, $k) : null; @endphp
<img
    src="{{ $media ? route('media.show', ['page' => $page->id, 'key' => $k]).'?v='.$media->updated_at->timestamp : $src }}"
    alt="{{ $alt }}"
    {{ $attributes }}
    @if ($page) data-media-target="media:{{ $page->id }}:{{ $k }}" @endif
>
