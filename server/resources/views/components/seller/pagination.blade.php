{{-- Static pagination footer. Wire to real links when the backend paginates. --}}
@props(['summary' => null, 'pages' => [1], 'current' => 1])

<div class="flex flex-col items-center justify-between gap-3 border-t border-gray-100 px-4 py-3 sm:flex-row">
    @if ($summary)
        <p class="text-xs font-medium text-gray-500">{{ $summary }}</p>
    @endif
    <nav class="flex items-center gap-2" aria-label="Pagination">
        <span aria-disabled="true" class="rounded-lg border border-gray-200 px-3 py-1.5 text-xs font-semibold text-gray-300">Previous</span>
        @foreach ($pages as $page)
            @if ((int) $page === (int) $current)
                <span class="rounded-lg border border-brand bg-brand px-3 py-1.5 text-xs font-bold text-white" aria-current="page">{{ $page }}</span>
            @else
                <span class="rounded-lg border border-gray-200 px-3 py-1.5 text-xs font-semibold text-gray-500">{{ $page }}</span>
            @endif
        @endforeach
        <span aria-disabled="true" class="rounded-lg border border-gray-200 px-3 py-1.5 text-xs font-semibold text-gray-300">Next</span>
    </nav>
</div>
