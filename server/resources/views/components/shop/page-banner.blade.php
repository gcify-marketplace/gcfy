@php
    $bannerImage = '[Banner Image]';
@endphp
<div class="relative w-full overflow-hidden">
    {{-- Gray placeholder box with correct aspect ratio --}}
    <div class="w-full aspect-[21/9] bg-gray-200 flex items-center justify-center relative">
        {{-- TODO(manual): image --}}
        <span class="text-gray-400 font-medium">{{ $bannerImage }}</span>

        {{-- Green tint overlay as seen in design --}}
        <div class="absolute inset-0 bg-[#D1FADF]/30 pointer-events-none"></div>
    </div>
</div>
