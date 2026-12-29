<x-layout :title="$link->title" :description="$link->preview">
    <x-slot:meta>
        <link href="{{ url('/feeds/links.xml') }}" type="application/atom+xml" rel="alternate" title="Sven Luijten's Links">
    </x-slot>

    <x-post :title="$link->title" :published-at="$link->published_at" feed="links">
        <p class="lead break-words">
            <a href="{{ $link->subject_url }}" class="link">{{ $link->title }}</a>
            <span class="text-base text-ink-muted">({{ $link->subject_domain }})</span>
        </p>

        {!! $link->rendered_content !!}
    </x-post>
</x-layout>
