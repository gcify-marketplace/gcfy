{{--
    Reusable Status Badge.
--}}
@props(['status'])

@php
    $styles = [
        'Active' => 'bg-green-100 text-green-700 border-green-200',
        'Delivered' => 'bg-green-100 text-green-700 border-green-200',
        'Completed' => 'bg-green-100 text-green-700 border-green-200',
        'Paid' => 'bg-green-100 text-green-700 border-green-200',
        'Connected' => 'bg-green-100 text-green-700 border-green-200',
        'Processing' => 'bg-blue-100 text-blue-700 border-blue-200',
        'Scheduled' => 'bg-blue-100 text-blue-700 border-blue-200',
        'Pending' => 'bg-yellow-100 text-yellow-700 border-yellow-200',
        'Draft' => 'bg-gray-100 text-gray-700 border-gray-200',
        'Sold' => 'bg-gray-100 text-gray-700 border-gray-200',
        'Archived' => 'bg-gray-100 text-gray-700 border-gray-200',
        'Expired' => 'bg-gray-100 text-gray-700 border-gray-200',
        'Refunded' => 'bg-gray-100 text-gray-700 border-gray-200',
        'Cancelled' => 'bg-red-100 text-red-700 border-red-200',
        'Failed' => 'bg-red-100 text-red-700 border-red-200',
        'Out of stock' => 'bg-red-100 text-red-700 border-red-200',
    ];
    $currentStyle = $styles[$status] ?? $styles['Draft'];
@endphp

<span class="px-2 py-0.5 rounded-full text-[10px] font-bold border {{ $currentStyle }}">
    {{ $status }}
</span>
