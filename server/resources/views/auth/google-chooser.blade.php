<x-guest-layout>
    <div class="flex flex-col" x-data="{ customOpen: {{ $errors->any() || $accounts->isEmpty() ? 'true' : 'false' }} }">
        {{-- Google Workspace style header --}}
        <div class="flex items-center gap-3">
            <svg class="h-7 w-7 shrink-0" viewBox="0 0 24 24" aria-hidden="true">
                <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" />
                <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" />
                <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l3.66-2.84z" />
                <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" />
            </svg>
            <div>
                <h1 class="text-xl font-bold tracking-tight text-gray-900">Choose an account</h1>
                <p class="text-xs text-gray-500">
                    to continue to <span class="font-semibold text-brand">GCfy</span>
                    @if ($requestedType === 'vendor')
                        <span class="ml-1 rounded-full bg-brand-50 px-2 py-0.5 text-[10px] font-bold uppercase text-brand">Partner Vendor</span>
                    @endif
                </p>
            </div>
        </div>

        @if ($errors->any())
            <div role="alert" class="mt-4 rounded-xl border border-red-200 bg-red-50 px-3.5 py-2.5 text-xs font-medium text-red-700">
                {{ $errors->first() }}
            </div>
        @endif

        {{-- One-click seeded @gordoncollege.edu.ph accounts --}}
        @if ($accounts->isNotEmpty())
            <div class="mt-5 divide-y divide-gray-100 overflow-hidden rounded-2xl border border-gray-200 bg-white">
                @foreach ($accounts as $account)
                    @php
                        $initial = mb_strtoupper(mb_substr($account->first_name ?: $account->email, 0, 1));
                    @endphp
                    <form method="POST" action="{{ route('auth.google.dev-complete') }}">
                        @csrf
                        <input type="hidden" name="email" value="{{ $account->email }}">
                        <input type="hidden" name="first_name" value="{{ $account->first_name }}">
                        <input type="hidden" name="last_name" value="{{ $account->last_name }}">
                        <button type="submit" class="flex w-full items-center gap-3 px-4 py-3 text-left transition-colors hover:bg-gray-50 focus-visible:bg-gray-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-brand">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-brand text-sm font-bold text-white">
                                {{ $initial }}
                            </span>
                            <span class="min-w-0 flex-1">
                                <span class="flex items-center gap-2">
                                    <span class="truncate text-sm font-semibold text-gray-900">{{ $account->name }}</span>
                                    @if ($account->isAdmin())
                                        <span class="shrink-0 rounded-full bg-brand-50 px-2 py-0.5 text-[10px] font-bold uppercase text-brand">Admin</span>
                                    @else
                                        <span class="shrink-0 rounded-full bg-gray-100 px-2 py-0.5 text-[10px] font-semibold capitalize text-gray-600">{{ $account->user_type }}</span>
                                    @endif
                                </span>
                                <span class="block truncate text-xs text-gray-500">{{ $account->email }}</span>
                            </span>
                            <svg class="h-4 w-4 shrink-0 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </button>
                    </form>
                @endforeach
            </div>
        @endif

        {{-- Expandable "Use another account" form --}}
        <div class="mt-4 overflow-hidden rounded-2xl border border-gray-200 bg-white">
            <button type="button"
                    @click="customOpen = !customOpen"
                    :aria-expanded="customOpen"
                    class="flex w-full items-center gap-3 px-4 py-3 text-left text-sm font-semibold text-gray-700 transition-colors hover:bg-gray-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-brand">
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-gray-100 text-gray-600">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                </span>
                <span class="flex-1">Use another account</span>
                <svg class="h-4 w-4 text-gray-400 transition-transform duration-150" :class="customOpen ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
            </button>

            <form x-show="customOpen" x-cloak method="POST" action="{{ route('auth.google.dev-complete') }}" class="space-y-3 border-t border-gray-100 bg-gray-50/60 p-4">
                @csrf
                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                    <div>
                        <label for="google_first_name" class="block text-xs font-semibold text-gray-700">First name</label>
                        <input id="google_first_name" name="first_name" type="text" maxlength="20" value="{{ old('first_name') }}" placeholder="Juan"
                               class="mt-1 h-10 w-full rounded-lg border-gray-300 bg-white text-sm shadow-sm focus:border-brand focus:ring-brand">
                    </div>
                    <div>
                        <label for="google_last_name" class="block text-xs font-semibold text-gray-700">Last name</label>
                        <input id="google_last_name" name="last_name" type="text" maxlength="20" value="{{ old('last_name') }}" placeholder="Dela Cruz"
                               class="mt-1 h-10 w-full rounded-lg border-gray-300 bg-white text-sm shadow-sm focus:border-brand focus:ring-brand">
                    </div>
                </div>
                <div>
                    <label for="google_email" class="block text-xs font-semibold text-gray-700">Google email</label>
                    <input id="google_email" name="email" type="email" required value="{{ old('email') }}"
                           placeholder="{{ $requestedType === 'vendor' ? 'shop.name@gmail.com' : '202510999@gordoncollege.edu.ph' }}"
                           class="mt-1 h-10 w-full rounded-lg border-gray-300 bg-white text-sm shadow-sm focus:border-brand focus:ring-brand">
                </div>
                <button type="submit" class="inline-flex min-h-[44px] w-full items-center justify-center rounded-lg bg-brand px-4 py-2 text-sm font-semibold text-white transition hover:bg-brand/90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand focus-visible:ring-offset-2">
                    Continue
                </button>
            </form>
        </div>

        {{-- Back link + Local Demo Mode badge --}}
        <div class="mt-5 flex flex-col items-center gap-3 text-center">
            <a href="{{ route('login') }}" class="text-xs font-semibold text-gray-500 hover:text-brand hover:underline">
                Back to email &amp; password sign-in
            </a>
            <span class="inline-flex items-center rounded-full border border-brand/20 bg-brand-50 px-3 py-1 text-[11px] font-medium text-brand">
                Local Demo Mode (add GOOGLE_CLIENT_ID in .env for live Google OAuth)
            </span>
        </div>
    </div>
</x-guest-layout>
