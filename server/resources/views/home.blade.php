<x-main-layout>
    <x-landing.hero />
    <x-landing.partner-row />
    <x-landing.brand-banner />
    <x-landing.feature-strip />
    <x-landing.campus-map />
    {{-- Shared background for the sections below the campus map.
         Exact stops from the Figma design (hex on purpose, not brand tokens).
         TODO(manual): confirm the 78% spring-green hex with the designer. --}}
    <div class="w-full bg-black bg-[linear-gradient(to_bottom,#000000_0%,#0D1F1A_78%,#2F2F2F_100%)]">
        <x-landing.category-grid />
        <x-landing.vendor-showcase />
        <x-landing.flash-deals />
        <x-landing.sell-cta />
        <x-landing.how-it-works />
        <x-landing.stats />
    </div>

</x-main-layout>
