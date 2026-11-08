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

{{-- Desktop: vertical list with thin track --}}
<nav aria-label="Information" class="hidden lg:block">
    <p class="text-xs font-semibold tracking-widest uppercase text-gray-500 mb-4">Information</p>
    <ul class="border-l border-gray-300 pl-0">
        @foreach($links as $link)
            @php $isActive = $current === $link['route'] || request()->routeIs($link['route']); @endphp
            <li class="group">
                <a href="{{ route($link['route']) }}"
                   aria-current="{{ $isActive ? 'page' : 'false' }}"
                   class="block -ml-px border-l-2 pl-4 py-2 text-sm font-medium transition-colors {{ $isActive ? 'border-brand text-gray-900 font-bold' : 'border-transparent text-gray-700 hover:text-gray-900' }}">
                    {{ $link['label'] }}
                </a>
            </li>
        @endforeach
    </ul>
</nav>

{{-- Mobile: horizontally scrollable pill row --}}
<div class="lg:hidden overflow-x-auto [scrollbar-width:none] -mx-4 px-4">
    <div class="flex gap-2 pb-2 whitespace-nowrap">
        @foreach($links as $link)
            @php $isActive = $current === $link['route'] || request()->routeIs($link['route']); @endphp
            <a href="{{ route($link['route']) }}"
               class="inline-block px-4 py-2 rounded-full text-sm font-medium transition-colors {{ $isActive ? 'bg-brand text-white' : 'border border-gray-200 text-gray-600 hover:bg-gray-50' }}">
                {{ $link['label'] }}
            </a>
        @endforeach
    </div>
</div>
