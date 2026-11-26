<x-main-layout>
    <div class="py-12 min-h-screen relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if (session("status"))
                <div role="status" class="mb-4 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm font-medium text-green-800">{{ session("status") }}</div>
            @endif

            {{-- Public Profile Header --}}
            <div class="relative mb-6 group">
                {{-- Banner Background --}}
                <div class="relative h-40 w-full rounded-t-3xl shadow-inner"
                     style="background-color: {{ $seller['banner_color'] ?? '#E5E7EB' }};">
                </div>

                <div class="bg-white rounded-b-3xl shadow-sm border border-gray-200 border-t-0 p-6 flex flex-col md:flex-row gap-6 items-center">
                    <div class="shrink-0 relative">
                        <div class="h-32 w-32 md:h-40 md:w-40 rounded-2xl overflow-hidden bg-white p-1 shadow-md border border-gray-100 relative">
                            <div class="h-full w-full rounded-xl overflow-hidden bg-gray-200">
                                @if(!empty($seller['avatar']))
                                    <img src="{{ asset('storage/' . $seller['avatar']) }}" alt="{{ $seller['name'] }}" decoding="async" fetchpriority="high" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-gray-400">
                                        <svg class="w-16 h-16" fill="currentColor" viewBox="0 0 24 24"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="flex-1 pt-4">
                        <h1 class="text-3xl font-bold text-gray-900 tracking-tight">{{ $seller['name'] ?? '' }}</h1>
                        <div class="flex flex-wrap items-center gap-3 mt-1">
                            <p class="text-gray-600 font-medium">{{ $seller['program'] ?? '' }}</p>
                            @if(!empty($seller['program']))
                                <span class="w-1 h-1 bg-gray-300 rounded-full"></span>
                            @endif
                            <p class="text-brand font-bold text-lg">{{ $seller['status'] ?? '' }}</p>
                        </div>
                        <div class="mt-4">
                            <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Biography</p>
                            <p class="text-gray-600 leading-relaxed max-w-2xl">{{ $seller['bio'] ?? 'No biography provided.' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                {{-- Main Content Area (Left aligned for public view) --}}
                <main class="lg:col-span-12">
                    <x-ui.card class="p-8">
                        <div class="flex items-center justify-between mb-8">
                            <div>
                                <h2 class="text-2xl font-bold text-gray-900">Listings</h2>
                                <p class="text-gray-500">Items available from this seller</p>
                            </div>
                            <span class="px-4 py-1.5 rounded-full text-sm font-bold bg-gray-100 text-gray-600 border border-gray-200">
                                {{ count($listings) }} items
                            </span>
                        </div>

                        @if (empty($listings))
                            <x-ui.empty-state title="No listings yet" message="This seller has not posted any items yet." />
                        @else
                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                                @foreach ($listings as $listing)
                                    <x-products.product-card :product="$listing" />
                                @endforeach
                            </div>
                        @endif
                    </x-ui.card>
                </main>
            </div>
        </div>
    </div>
</x-main-layout>
