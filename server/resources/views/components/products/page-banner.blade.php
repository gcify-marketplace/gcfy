@php
    $bannerImage = 'images/productList/productListBanner.jpg';
    $hasBanner = file_exists(public_path($bannerImage));
@endphp
<div class="relative w-full overflow-hidden">
    {{-- Banner Image with a smaller aspect ratio to show more content below --}}
    @if ($hasBanner)
        <div class="w-full aspect-[21/7] bg-gray-200 flex items-center justify-center relative overflow-hidden">
            <x-ui.img src="{{ asset($bannerImage) }}" alt="Product List Banner" loading="eager" class="w-full h-full object-cover" />

            {{-- Green tint overlay as seen in design --}}
            <div class="absolute inset-0 bg-[#D1FADF]/30 pointer-events-none"></div>
        </div>
    @else
        {{-- // TODO(manual): add banner image. --}}
        <div class="h-40 md:h-56 w-full bg-brand flex items-center justify-center relative overflow-hidden">
            <span class="text-white/80 text-sm">Product List Banner</span>
        </div>
    @endif
</div>
