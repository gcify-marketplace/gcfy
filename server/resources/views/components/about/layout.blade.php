{{-- Layout wrapper for About / Information pages.
     Props: active, eyebrow, title, subtitle, meta. Title may contain <br>. --}}
@props(['active' => null, 'eyebrow' => null, 'title' => null, 'subtitle' => null, 'meta' => null])

<x-main-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 lg:py-14">
        <div class="grid lg:grid-cols-[220px_1fr] gap-10 lg:gap-16">
            <div class="lg:sticky lg:top-24 self-start">
                <x-about.sidebar :active="$active" />
            </div>
            <div>
                <header class="mb-8">
                    @if($eyebrow)
                        <p class="text-xs font-semibold tracking-widest uppercase text-brand">{{ $eyebrow }}</p>
                    @endif
                    @if($title)
                        <h1 class="text-4xl sm:text-5xl font-extrabold tracking-tight text-gray-950 leading-tight mt-2">{!! $title !!}</h1>
                    @endif
                    @if($subtitle)
                        <p class="mt-4 text-base sm:text-lg text-gray-500 max-w-2xl leading-relaxed">{{ $subtitle }}</p>
                    @endif
                    @if($meta)
                        <p class="mt-4 flex items-center gap-2 text-xs text-gray-500">
                            <span class="h-1.5 w-1.5 rounded-full bg-brand"></span>
                            {{ $meta }}
                        </p>
                    @endif
                </header>
                {{ $slot }}
            </div>
        </div>
    </div>
</x-main-layout>
