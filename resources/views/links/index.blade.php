@php use Illuminate\Support\Str; @endphp
{{-- Only the intro is on paper; the clippings lie straight on the cream. A sticky header would show through between them. --}}
<x-layout title="Links" description="Things Sven found elsewhere on the web, with a bit of commentary" :paper="false">
    <x-slot:meta>
        <link href="{{ url('/feeds/links.xml') }}" type="application/atom+xml" rel="alternate" title="Sven Luijten's Links">
    </x-slot>

    <x-paper class="mb-12">
        <h1 class="mb-3">Links</h1>
        <p class="lead">
            Things I found elsewhere on the web, with a few words on why I think they're worth your time.
        </p>
    </x-paper>

    @foreach ($years as $year => $links)
        <section class="mb-14">
            <div class="mb-8 flex items-baseline gap-4">
                <h2 class="text-[2.5rem]">{{ $year }}</h2>
                <span class="text-[0.9375rem] text-ink-muted">{{ count($links) }} {{ Str::plural('link', count($links)) }}</span>
            </div>

            {{-- On wider screens, the right column starts a bit lower, so the clippings don't line up too neatly. --}}
            <div class="grid items-start gap-x-8 gap-y-10 md:grid-cols-2 md:[&>:nth-child(even)]:mt-10">
                @foreach ($links as $link)
                    <x-clipping :$link />
                @endforeach
            </div>
        </section>
    @endforeach
</x-layout>
