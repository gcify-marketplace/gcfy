{{-- Wraps the search and filter controls on seller list pages. --}}
<div {{ $attributes->merge(['class' => 'flex flex-col gap-3 rounded-2xl border border-gray-200 bg-white p-4 shadow-sm md:flex-row md:items-center']) }}>
    {{ $slot }}
</div>
