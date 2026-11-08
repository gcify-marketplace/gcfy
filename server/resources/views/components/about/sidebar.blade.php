{{-- Sidebar for the About / Information pages.
     Props: active (route key or label). Links come from one array here. --}}
@php
    $links = [
        ['key' => 'about', 'label' => 'About Us', 'route' => 'about'],
        ['key' => 'academic-integrity', 'label' => 'Academic Integrity', 'route' => 'academic-integrity'],
        ['key' => 'blog', 'label' => 'Blog', 'route' => 'blog'],
        ['key' => 'legal', 'label' => 'Legal', 'route' => 'about.legal'],
        ['key' => 'terms', 'label' => 'Terms', 'route' => 'about.terms'],
        ['key' => 'privacy', 'label' => 'Privacy Policy', 'route' => 'about.privacy'],
        ['key' => 'cookie-settings', 'label' => 'Cookie Settings', 'route' => 'about.cookie-settings'],
        ['key' => 'cookie-statement', 'label' => 'Cookie Statement', 'route' => 'about.cookie-statement'],
        ['key' => 'copyright', 'label' => 'Copyright & DSA', 'route' => 'about.copyright'],
    ];
    $current = $active ?? request()->route()?->getName();
@endphp

{{-- Desktop: vertical list with sliding highlight --}}
@php
    $activeIndex = 0;
    foreach ($links as $i => $link) {
        if ($current === $link['route'] || request()->routeIs($link['route'])) { $activeIndex = $i; break; }
    }
@endphp
<nav aria-label="Information" class="hidden lg:block">
    <p class="text-xs font-semibold tracking-widest uppercase text-gray-500 mb-4">Information</p>
    <ul class="pl-0 space-y-1 relative" x-data="{
        active: {{ $activeIndex }},
        show: false,
        highlight: { x: 0, y: 0, w: 0, h: 0 },
        hover(i, el) {
            const r = el.getBoundingClientRect();
            const c = this.$refs.wrap.getBoundingClientRect();
            this.highlight = { x: r.left - c.left, y: r.top - c.top, w: r.width, h: r.height };
            this.show = true;
        },
        leave() { this.show = false; }
    }" x-ref="wrap">
        {{-- track line on the side --}}
        <span class="absolute left-0 top-0 bottom-0 w-px bg-gray-200"></span>
        {{-- sliding bubble highlight (only on hover) --}}
        <span class="absolute rounded-xl bg-brand/10 transition-all duration-300 ease-out pointer-events-none"
              :class="show ? 'opacity-100' : 'opacity-0'"
              :style="`transform: translate(${highlight.x}px, ${highlight.y}px); width: ${highlight.w}px; height: ${highlight.h}px`"></span>
        @foreach($links as $i => $link)
            @php $isActive = $current === $link['route'] || request()->routeIs($link['route']); @endphp
            <li class="group">
                <a href="{{ route($link['route']) }}" x-ref="b{{ $i }}"
                   @mouseenter="hover({{ $i }}, $el)"
                   @mouseleave="leave()"
                   aria-current="{{ $isActive ? 'page' : 'false' }}"
                   class="relative z-10 block px-3 py-2 text-sm font-medium rounded-xl transition-colors {{ $isActive ? 'text-brand font-bold' : 'text-gray-700 hover:text-gray-900' }}">
                    {{ $link['label'] }}
                </a>
            </li>
        @endforeach
    </ul>
</nav>

{{-- Mobile: horizontally scrollable pill row with sliding highlight --}}
@php
    $activeIndex = 0;
    foreach ($links as $i => $link) {
        if ($current === $link['route'] || request()->routeIs($link['route'])) { $activeIndex = $i; break; }
    }
@endphp
<div class="lg:hidden overflow-x-auto [scrollbar-width:none] -mx-4 px-4">
    <div x-data="{
            active: {{ $activeIndex }},
            highlight: { x: 0, w: 0 },
            set(i, el) {
                this.active = i;
                const r = el.getBoundingClientRect();
                const c = this.$refs.wrap.getBoundingClientRect();
                this.highlight = { x: r.left - c.left, w: r.width };
            },
            init() {
                this.$nextTick(() => { const b = this.$refs['b{{ $activeIndex }}']; if (b) this.set({{ $activeIndex }}, b); });
            }
        }" x-ref="wrap" class="relative flex gap-1 pb-2 whitespace-nowrap p-1 bg-gray-100 rounded-full">
        <span class="absolute top-1 bottom-1 rounded-full bg-brand transition-all duration-300 ease-out pointer-events-none"
              :style="`transform: translateX(${highlight.x}px); width: ${highlight.w}px`"></span>
        @foreach($links as $i => $link)
            @php $isActive = $current === $link['route'] || request()->routeIs($link['route']); @endphp
            <a href="{{ route($link['route']) }}" x-ref="b{{ $i }}"
               class="relative z-10 inline-block px-4 py-2 rounded-full text-sm font-medium transition-colors {{ $isActive ? 'text-white' : 'text-gray-600 hover:text-gray-900' }}">
                {{ $link['label'] }}
            </a>
        @endforeach
    </div>
</div>
