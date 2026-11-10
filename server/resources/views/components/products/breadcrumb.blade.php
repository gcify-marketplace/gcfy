{{-- NOT WIRED YET: planned for products/show.blade.php. Placeholder crumbs and # links to be replaced. Do not delete. --}}
@php
    $breadcrumbs = [
        ['label' => '[Marketplace]', 'href' => '#'],
        ['label' => '[Category]', 'href' => '#'],
        ['label' => '[Product name]', 'href' => null],
    ];
@endphp
<nav class="flex items-center gap-2 text-sm text-gray-500 mb-6">
    @foreach($breadcrumbs as $index => $crumb)
        <div class="flex items-center gap-2">
            @if($crumb['href'])
                <a href="{{ $crumb['href'] }}" class="hover:text-brand transition">{{ $crumb['label'] }}</a>
            @else
                <span class="font-medium text-gray-900">{{ $crumb['label'] }}</span>
            @endif

            @if(!$loop->last)
                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            @endif
        </div>
    @endforeach
</nav>
