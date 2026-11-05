@php
    $bannerImage = asset('images/productList/productListBanner.jpg');
@endphp
<div class="relative w-full overflow-hidden">
    {{-- Banner Image with a smaller aspect ratio to show more content below --}}
    <div class="w-full aspect-[21/7] bg-gray-200 flex items-center justify-center relative overflow-hidden">
        <img src="{{ $bannerImage }}" alt="Product List Banner" class="w-full h-full object-cover">

        {{-- Green tint overlay as seen in design --}}
        <div class="absolute inset-0 bg-[#D1FADF]/30 pointer-events-none"></div>
    </div>
</div>
