@props(['active' => null])

@php
    $groups = [
        [
            'label' => 'INFORMATION',
            'links' => [
                ['key' => 'about', 'label' => 'About Us', 'route' => 'about'],
                ['key' => 'academic-integrity', 'label' => 'Academic Integrity', 'route' => 'academic-integrity'],
                ['key' => 'blog', 'label' => 'Blog', 'route' => 'blog'],
                ['key' => 'legal', 'label' => 'Legal', 'route' => 'about.legal'],
                ['key' => 'terms', 'label' => 'Terms', 'route' => 'about.terms'],
                ['key' => 'privacy', 'label' => 'Privacy Policy', 'route' => 'about.privacy'],
                ['key' => 'cookie-settings', 'label' => 'Cookie Settings', 'route' => 'about.cookie-settings'],
                ['key' => 'cookie-statement', 'label' => 'Cookie Statement', 'route' => 'about.cookie-statement'],
                ['key' => 'copyright', 'label' => 'Copyright & DSA', 'route' => 'about.copyright'],
            ],
        ],
        [
            'label' => 'SUPPORT',
            'links' => [
                ['key' => 'customer-support', 'label' => 'Customer Support', 'route' => 'support.customer-support'],
                ['key' => 'contact', 'label' => 'Contact Us', 'route' => 'support.contact'],
                ['key' => 'help-center', 'label' => 'Help Center', 'route' => 'support.help-center'],
            ],
        ],
    ];

    $current = $active ?? request()->route()?->getName();

    $isActive = function ($link) use ($current) {
        return $current === $link['route'] || request()->routeIs($link['route']);
    };
@endphp

<nav x-data="reveal" :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-8'" aria-label="Information" class="space-y-6 transition-all duration-700 ease-out motion-reduce:transition-none motion-reduce:transform-none">
    @foreach ($groups as $group)
        <div>
            <p class="mb-2 text-xs font-semibold uppercase tracking-widest text-gray-500">{{ $group['label'] }}</p>
            <ul class="space-y-1 border-l border-gray-200">
                @foreach ($group['links'] as $link)
                    @php $activeLink = $isActive($link); @endphp
                    <li>
                        <a href="{{ route($link['route']) }}"
                           aria-current="{{ $activeLink ? 'page' : 'false' }}"
                           class="block border-l-2 -ml-px py-1.5 pl-3 text-sm transition-all duration-200 motion-reduce:transition-none motion-reduce:transform-none {{ $activeLink ? 'border-gray-900 font-bold text-gray-900' : 'border-transparent text-gray-600 hover:border-gray-300 hover:text-gray-900' }}">
                            {{ $link['label'] }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    @endforeach
</nav>
