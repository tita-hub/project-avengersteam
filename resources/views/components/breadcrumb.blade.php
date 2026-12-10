@props(['items' => [], 'max' => null])

<nav class="news-breadcrumb" aria-label="Breadcrumb"
    @if($max) style="max-width: {{ $max }}; margin-left: auto; margin-right: auto;" @endif>

    @foreach($items as $item)
        @php
            $label = is_array($item) ? $item['label'] : $item;
            $url   = is_array($item) ? ($item['url'] ?? null) : null;
        @endphp

        @if(!$loop->first)
            <i class="bi bi-chevron-right" aria-hidden="true"></i>
        @endif

        @if($loop->last)
            <span class="current" aria-current="page">{{ $label }}</span>
        @elseif($url)
            <a href="{{ $url }}" class="news-breadcrumb-link">{{ $label }}</a>
        @else
            <span>{{ $label }}</span>
        @endif
    @endforeach
</nav>
