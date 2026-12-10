@props(['items' => [], 'max' => null])

<nav class="news-breadcrumb" aria-label="Breadcrumb"
    @if($max) style="max-width: {{ $max }}; margin-left: auto; margin-right: auto;" @endif>

    @foreach($items as $item)
        @php
            $label    = is_array($item) ? $item['label'] : $item;
            $url      = is_array($item) ? ($item['url'] ?? null) : null;
            $children = is_array($item) ? ($item['children'] ?? []) : [];
        @endphp

        @if(!$loop->first)
            <i class="bi bi-chevron-right" aria-hidden="true"></i>
        @endif

        @if($loop->last)
            <span class="current" aria-current="page">{{ $label }}</span>

        @elseif(count($children))
            <span class="crumb-dropdown">
                <button type="button" class="crumb-dropdown-btn"
                    aria-haspopup="true" aria-expanded="false">
                    {{ $label }}
                    <i class="bi bi-caret-down-fill" aria-hidden="true"></i>
                </button>

                <div class="crumb-dropdown-menu" hidden>
                    @foreach($children as $child)
                        <a href="{{ $child['url'] }}">{{ $child['label'] }}</a>
                    @endforeach
                </div>
            </span>

        @elseif($url)
            <a href="{{ $url }}" class="news-breadcrumb-link">{{ $label }}</a>

        @else
            <span>{{ $label }}</span>
        @endif
    @endforeach
</nav>

@once
<script>
document.addEventListener('click', function (e) {
    var btn = e.target.closest('.crumb-dropdown-btn');

    document.querySelectorAll('.crumb-dropdown').forEach(function (box) {
        var b = box.querySelector('.crumb-dropdown-btn');
        var m = box.querySelector('.crumb-dropdown-menu');
        var isThis = btn && box.contains(btn);

        if (isThis) {
            var open = m.hidden;
            m.hidden = !open;
            b.setAttribute('aria-expanded', String(open));
        } else {
            m.hidden = true;
            b.setAttribute('aria-expanded', 'false');
        }
    });
});

document.addEventListener('keydown', function (e) {
    if (e.key !== 'Escape') return;
    document.querySelectorAll('.crumb-dropdown-menu').forEach(function (m) { m.hidden = true; });
});
</script>
@endonce
