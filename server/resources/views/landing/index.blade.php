<x-main-layout>
    @push('styles')
        <style>body { background-color: #0a0a0a; }</style>
    @endpush
    <x-landing.hero />
    <x-landing.partner-row :heading="$partnerRow['heading']" :link-label="$partnerRow['linkLabel']" :link-href="$partnerRow['linkHref']" :cards="$partnerRow['cards']" />
    <x-landing.brand-banner />
    <x-landing.feature-strip :items="$featureStrip['items']" :aria-label="$featureStrip['ariaLabel']" :duration-ms="$featureStrip['durationMs']" />
    <x-landing.campus-map />
    {{-- Shared background for the sections below the campus map.
         Exact stops from the Figma design (hex on purpose, not brand tokens).
         TODO(manual): confirm the 78% spring-green hex with the designer. --}}
    <div class="w-full bg-black bg-[linear-gradient(to_bottom,#000000_0%,#0D1F1A_78%,#2F2F2F_100%)]">
        <x-landing.category-grid :categories="$categories" />
        <x-landing.vendor-showcase :categories="$vendorCategories" :vendors="$vendors" :meetups="$meetups" />
        <x-landing.flash-deals :deals="$flashDeals" />
        <x-landing.sell-cta />
        <x-landing.how-it-works :steps="$howItWorks" />
        <x-landing.stats :stats="$stats" />
    </div>

</x-main-layout>
