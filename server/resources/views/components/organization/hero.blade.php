{{--
    Organizations hero banner.

    Full-width Gordon College cover photo. object-cover keeps the artwork's
    aspect ratio (2.7:1) intact inside the 16/5 slot and crops top/bottom on
    narrow screens without stretching or distorting. If the asset fails to
    load, the image removes itself and the neutral beige slot background shows.
--}}
<div {{ $attributes->merge(['class' => 'aspect-[16/5] w-full overflow-hidden rounded-xl bg-[#E7E2D5]']) }}>
    <img src="{{ asset('images/organization/GORDONCOLLEGE_COVER.png') }}" alt="Gordon College cover"
         width="850" height="315" loading="eager" fetchpriority="high" decoding="async"
         class="h-full w-full object-cover"
         onerror="this.onerror=null; this.remove();">
</div>
