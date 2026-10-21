<x-main-layout>
    <x-landing.hero />
    <x-landing.partner-row />
    <x-landing.brand-banner />
    <x-landing.feature-strip />
    <x-landing.campus-map />
    {{-- Shared background for the sections below the campus map.
         Exact stops from the Figma design (hex on purpose, not brand tokens).
         TODO(manual): confirm the 78% spring-green hex with the designer. --}}
    <div class="w-full bg-[linear-gradient(to_bottom,#000000_57%,#0D1F1A_78%,#3C3C3C_100%)]">
        <x-landing.category-grid />
        <x-landing.vendor-showcase />
        <x-landing.flash-deals />
    </div>
</x-main-layout>
