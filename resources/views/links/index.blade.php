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

    @foreach ($years as $year => $clippings)
        <clipping-strip class="mb-8 block">
            <div class="flex min-h-11 items-center gap-4">
                <h2 class="text-[2.5rem]">{{ $year }}</h2>
                <span class="text-[0.9375rem] text-ink-muted">{{ count($clippings) }} {{ Str::plural('link', count($clippings)) }}</span>

                {{-- Shown by the script when there's more than fits. --}}
                <div data-controls class="ml-auto flex gap-2" hidden>
                    <button type="button" data-direction="-1" aria-label="Newer links in {{ $year }}" class="clippings-button">&larr;</button>
                    <button type="button" data-direction="1" aria-label="Older links in {{ $year }}" class="clippings-button">&rarr;</button>
                </div>
            </div>

            <div class="clippings" tabindex="0" role="region" aria-label="Links from {{ $year }}">
                @foreach ($clippings as $clipping)
                    <x-clipping
                        :link="$clipping['link']"
                        :size="$clipping['size']"
                        data-lane="{{ $clipping['lane'] }}"
                        style="grid-area: {{ $clipping['lane'] }} / {{ $clipping['column'] }} / auto / span {{ $clipping['span'] }}"
                    />
                @endforeach
            </div>
        </clipping-strip>
    @endforeach
</x-layout>
