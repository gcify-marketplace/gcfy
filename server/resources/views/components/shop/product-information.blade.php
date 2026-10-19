@php
    $info = [
        'Product Name' => '[Product Name]',
        'Product Main Tag' => '[Main Tag]',
        'Product Price' => '[Price]',
        'Product Description' => '[Description]',
        'Product Posted Date' => '[Posted Date]',
    ];
@endphp
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
    <h2 class="text-lg font-bold text-gray-900 mb-4">Product Information</h2>
    <div class="space-y-3">
        @foreach($info as $label => $value)
            <div class="flex flex-col py-2 border-b border-gray-50 last:border-0">
                <span class="text-xs text-gray-400 uppercase tracking-wider font-semibold">{{ $label }}</span>
                <span class="text-sm font-medium text-gray-900 mt-1">{{ $value }}</span>
            </div>
        @endforeach
    </div>
</div>
