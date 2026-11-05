@php
    $summary = [
        'Availability' => '[Availability]',
        'Quantity Sold' => '[Quantity Sold]',
        'Product Rating' => '[Rating]',
        'Rating Quantity' => '[Rating Quantity]',
    ];
@endphp
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
    <h2 class="text-lg font-bold text-gray-900 mb-4">Product Summary</h2>
    <div class="space-y-3">
        @foreach($summary as $label => $value)
            <div class="flex justify-between items-center py-2 border-b border-gray-50 last:border-0">
                <span class="text-sm text-gray-500">{{ $label }}</span>
                <span class="text-sm font-semibold text-gray-900">
                    @if($label === 'Product Rating')
                        <div class="flex items-center gap-1">
                            <span class="mr-1">{{ $value }}</span>
                            @for($i = 0; $i < 5; $i++)
                                <svg class="w-3 h-3 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.462a1 1 0 00.95-.69l1.07-3.292z"/>
                                </svg>
                                {{-- TODO(manual): star rating color --}}
                            @endfor
                        </div>
                    @else
                        {{ $value }}
                    @endif
                </span>
            </div>
        @endforeach
    </div>
</div>
