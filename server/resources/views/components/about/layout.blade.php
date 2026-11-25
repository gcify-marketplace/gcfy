{{-- Layout wrapper for About / Information pages.
     Props: active, eyebrow, title, subtitle, meta. Title may contain <br>. --}}
@props(['active' => null, 'eyebrow' => null, 'title' => null, 'subtitle' => null, 'meta' => null])

<x-main-layout>
    <div class="w-full relative z-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 lg:py-14 bg-gray-100/90 rounded-2xl shadow-lg backdrop-blur-sm min-h-screen overflow-hidden" style="view-transition-name: about-card;">
            <div class="grid grid-cols-1 lg:grid-cols-[220px_1fr] gap-10 lg:gap-16 min-w-0">
                <aside class="self-start min-w-0">
                    <x-about-sidebar :active="$active" />
                </aside>
                <div class="min-w-0">
                <header class="mb-8">
                    @if($eyebrow)
                        <p class="text-xs font-semibold tracking-widest uppercase text-brand">{{ $eyebrow }}</p>
                    @endif
                    @if($title)
                        <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight text-gray-950 leading-tight mt-2 break-words">{!! $title !!}</h1>
                    @endif
                    @if($subtitle)
                        <p class="mt-4 text-sm sm:text-lg text-gray-800 max-w-2xl leading-relaxed font-medium break-words">{{ $subtitle }}</p>
                    @endif
                    @if($meta)
                        <p class="mt-4 flex items-center gap-2 text-xs text-gray-700 font-medium">
                            <span class="h-1.5 w-1.5 rounded-full bg-brand"></span>
                            {{ $meta }}
                        </p>
                    @endif
                </header>
                {{ $slot }}
                </div>
            </div>
        </div>
    </div>
</x-main-layout>
