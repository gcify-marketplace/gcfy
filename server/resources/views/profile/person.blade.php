<x-main-layout>
    {{-- /people/{user}: ProfileController@person. A member as other members see it: trust signals only,
         never phone, e-mail or student ID. The Message button exists only for a store that already
         has an order or chat with this person. --}}
    <div class="py-12 min-h-screen">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            @if (session('status'))
                <div role="status" class="rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm font-medium text-green-800">{{ session('status') }}</div>
            @endif

            <div>
                <div class="h-32 w-full rounded-t-3xl" style="background-color: {{ $person['banner_color'] }};"></div>
                <div class="bg-white rounded-b-3xl shadow-sm border border-gray-200 border-t-0 p-6 flex flex-col md:flex-row gap-6 md:items-center">
                    <div class="h-28 w-28 shrink-0 rounded-2xl overflow-hidden bg-gray-100 border border-gray-100 shadow-sm -mt-16 md:mt-0">
                        @if (! empty($person['avatar']))
                            <img src="{{ asset('storage/'.$person['avatar']) }}" alt="{{ $person['name'] }}" class="h-full w-full object-cover">
                        @else
                            <div class="h-full w-full flex items-center justify-center text-gray-400">
                                <svg class="w-14 h-14" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
                            </div>
                        @endif
                    </div>

                    <div class="flex-1 min-w-0">
                        <h1 class="text-2xl font-bold text-gray-900 tracking-tight">{{ $person['name'] }}</h1>
                        <p class="mt-1 text-sm text-gray-600">
                            <span class="font-bold text-brand">{{ $person['type'] }}</span>
                            @if ($person['program'])
                                &middot; {{ $person['program'] }}
                            @endif
                            @if ($person['college'])
                                <span class="text-gray-400">({{ $person['college'] }})</span>
                            @endif
                        </p>
                        @if ($person['joined'])
                            <p class="mt-1 text-xs text-gray-400">Member since {{ $person['joined'] }}</p>
                        @endif
                        @if ($person['bio'])
                            <p class="mt-3 max-w-2xl text-sm text-gray-600 leading-relaxed">{{ $person['bio'] }}</p>
                        @endif
                    </div>

                    <div class="flex flex-col gap-2 shrink-0">
                        @if ($isSelf)
                            <a href="{{ route('profile.edit', ['tab' => 'settings']) }}" class="rounded-xl border border-gray-200 px-4 py-2 text-center text-sm font-bold text-gray-700 hover:bg-gray-50">Edit my profile</a>
                        @elseif ($message && isset($message['url']))
                            <a href="{{ $message['url'] }}" class="rounded-xl bg-brand px-4 py-2 text-center text-sm font-bold text-white hover:opacity-90">Message</a>
                        @elseif ($message && isset($message['action']))
                            <form method="POST" action="{{ $message['action'] }}">
                                @csrf
                                <button type="submit" class="w-full rounded-xl bg-brand px-4 py-2 text-sm font-bold text-white hover:opacity-90">Message</button>
                            </form>
                        @endif
                        @if ($store)
                            <a href="{{ $store['url'] }}" class="rounded-xl border border-brand px-4 py-2 text-center text-sm font-bold text-brand hover:bg-brand hover:text-white transition">Visit {{ $store['name'] }}</a>
                        @endif
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <x-ui.card class="p-5">
                    <p class="text-xs font-bold uppercase tracking-wider text-gray-400">Completed orders</p>
                    <p class="mt-1 text-2xl font-black text-gray-900">{{ $person['completed_orders'] }}</p>
                    <p class="text-xs text-gray-500">as a buyer</p>
                </x-ui.card>
                <x-ui.card class="p-5">
                    <p class="text-xs font-bold uppercase tracking-wider text-gray-400">Reviews written</p>
                    <p class="mt-1 text-2xl font-black text-gray-900">{{ $person['reviews_count'] }}</p>
                    <p class="text-xs text-gray-500">for stores on GCfy</p>
                </x-ui.card>
                <x-ui.card class="p-5">
                    <p class="text-xs font-bold uppercase tracking-wider text-gray-400">Store</p>
                    <p class="mt-1 text-base font-bold text-gray-900 truncate">{{ $store['name'] ?? 'None' }}</p>
                    <p class="text-xs text-gray-500">{{ $store ? 'also sells on GCfy' : 'buys on GCfy' }}</p>
                </x-ui.card>
            </div>

            <x-ui.card class="p-6">
                <h2 class="text-lg font-bold text-gray-900">Recent reviews</h2>
                @forelse ($reviews as $review)
                    <div class="mt-4 border-t border-gray-100 pt-4 first:border-0 first:pt-0">
                        <div class="flex items-center justify-between gap-3 text-sm">
                            <span class="font-semibold text-gray-900">{{ $review['store'] ?? 'A store' }}</span>
                            <span class="text-xs text-gray-400">{{ $review['date'] }}</span>
                        </div>
                        <p class="mt-1 text-amber-500 text-sm" aria-label="{{ $review['rating'] }} out of 5 stars">
                            {{ str_repeat('★', $review['rating']) }}<span class="text-gray-300">{{ str_repeat('★', max(0, 5 - $review['rating'])) }}</span>
                        </p>
                        @if ($review['comment'])
                            <p class="mt-1 text-sm text-gray-600">{{ $review['comment'] }}</p>
                        @endif
                    </div>
                @empty
                    <p class="mt-2 text-sm text-gray-500">No reviews yet.</p>
                @endforelse
            </x-ui.card>

            <p class="text-center text-xs text-gray-400">For everyone's safety, GCfy never shows phone numbers, e-mail addresses or student IDs on profiles.</p>
        </div>
    </div>
</x-main-layout>
