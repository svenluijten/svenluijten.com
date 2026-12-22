@php use Illuminate\Support\Str; @endphp
{{-- Laid out like the blog (see blog-posts/index): a timeline of cards, without paper or a sticky header. --}}
<x-layout title="Links" description="Things Sven found elsewhere on the web, with a bit of commentary" :paper="false">
    <x-slot:meta>
        <link href="{{ url('/feeds/links.xml') }}" type="application/atom+xml" rel="alternate" title="Sven Luijten's Links">
    </x-slot>

    <div class="my-8 space-y-12">
        @foreach($links as $year => $linksInYear)
            <div class="relative flex flex-col gap-2 | md:flex-row md:gap-8">
                <div class="w-24 shrink-0 pt-3 | md:text-right">
                    <div class="sticky top-2">
                        <span class="font-heading text-4xl">{{ $year }}</span>
                        <div class="mt-1 text-sm text-ink-muted">{{ count($linksInYear) }} {{ Str::plural('link', count($linksInYear)) }}</div>
                    </div>
                </div>

                <div class="relative hidden w-px shrink-0 bg-line-strong | md:block"></div>

                <div class="min-w-0 flex-1 space-y-6">
                    @foreach($linksInYear as $link)
                        <article class="relative">
                            {{-- Timeline node: centred on the vertical rule, 40px left of the card. --}}
                            <div class="absolute -left-10 top-8 hidden h-4 w-4 rounded-full border-4 border-primary bg-tertiary | md:block"></div>

                            <div class="rounded-card border border-line bg-surface p-6 shadow-card">
                                <div class="mb-4 flex items-start justify-between gap-4">
                                    <div class="min-w-0">
                                        <h3><a href="{{ $link->subject_url }}" class="link">{{ $link->title }}</a></h3>
                                        <p class="mt-1 break-words text-sm text-ink-muted">{{ $link->subject_domain }}</p>
                                    </div>

                                    <a href="{{ route('links.show', $link) }}" class="shrink-0 whitespace-nowrap pt-1 text-sm text-ink-muted hover:underline" title="Permalink">
                                        <time datetime="{{ $link->published_at->toDateString() }}">{{ $link->published_at->format('M j') }}</time>
                                    </a>
                                </div>

                                <div class="prose">{!! $link->rendered_content !!}</div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
</x-layout>
