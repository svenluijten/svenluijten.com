@props(['link', 'size'])

{{--
    The subject on a torn-out scrap, fastened to a sheet with the start of the commentary (see .clipping in app.css).
    Its look follows from the ID, so it stays the same when links are added. The cycles have different lengths, which
    keeps combinations from repeating quickly.
--}}
<article {{ $attributes->class([
    'clipping',
    "size-{$size}",
    'tear-'.$link->id % 4,
    'stock-'.$link->id % 5,
    'label-'.$link->id % 3,
    'fastener-'.$link->id % 7,
    'drop-'.$link->id % 4,
    'leans-right' => $link->id % 2 === 0,
]) }}>
    <div class="scrap">
        <p class="domain">{{ $link->subject_domain }}</p>
        <h3><a href="{{ $link->subject_url }}">{{ $link->title }}</a></h3>
    </div>

    <div class="commentary">
        <p>{{ $link->preview }}</p>

        <a href="{{ route('links.show', $link) }}" class="link">
            <time datetime="{{ $link->published_at->toDateString() }}">{{ $link->published_at->format('F jS') }}</time>
            @if (str_ends_with($link->preview, '...'))
                &middot; <span class="font-semibold text-ink">Read the rest</span>
            @endif
        </a>
    </div>
</article>
