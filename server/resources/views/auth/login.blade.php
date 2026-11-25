<x-guest-layout>
    <div class="flex flex-col">
        {{-- Logo (top-left, left-aligned). Wrapper crops the PNG's transparent padding
             (artwork occupies only rows 419-657 of the 1080px square canvas). --}}
        <div class="shrink-0 w-96 max-w-full overflow-hidden" style="aspect-ratio: 1080 / 239;">
            <img src="{{ asset('images/auth/LogInTag.png') }}" alt="GCfy" decoding="async" fetchpriority="high" class="w-full h-auto" style="margin-top: -38.8%;">
        </div>

        {{-- Heading + intro --}}
        {{-- TODO(manual): confirm the exact heading wording shown in the mockup --}}
        <h1 class="mt-6 text-2xl font-bold text-gray-900">Welcome Back</h1>
        <p class="mt-2 text-sm text-gray-600">
            Access the Gordon College marketplace to buy, sell items safely within our campus community. Enter your institutional credentials information below to get started.
        </p>

        <!-- Session Status -->
        <x-auth-session-status class="mt-4" :status="session('status')" />

        <form method="POST" action="{{ route('login') }}" class="mt-4">
            @csrf

            <!-- Email Address -->
            <div class="mb-3">
                <x-input-label for="email" :value="__('Domain Email Account')" />
                <div class="relative mt-1">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                    </span>
                    <x-text-input id="email" class="block pl-10 pr-3 w-full h-11 rounded-lg border-0 bg-gray-100 focus:ring-brand text-base" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
                </div>
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <!-- Password -->
            <div>
                <x-input-label for="password" :value="__('Password')" />
                <div class="relative mt-1" x-data="{ show: false }">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                    </span>
                    <x-text-input id="password" class="block pl-10 pr-12 w-full h-11 rounded-lg border-0 bg-gray-100 focus:ring-brand text-base"
                                    type="password"
                                    x-bind:type="show ? 'text' : 'password'"
                                    name="password"
                                    required autocomplete="current-password" />
                    <button type="button"
                            class="absolute inset-y-0 right-0 flex h-full w-11 items-center justify-center text-gray-400 hover:text-brand"
                            x-on:click="show = !show"
                            x-bind:aria-label="show ? 'Hide password' : 'Show password'">
                        <svg x-show="!show" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-6.068 7-11.542 7-4.478 0-8.268-2.943-9.542-7z" />
                        </svg>
                        <svg x-show="show" x-cloak class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88L6.59 6.59m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                        </svg>
                    </button>
                </div>
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            {{-- Forgot password - "Reset Password." opens the instructions modal --}}
            <div class="mt-3 text-sm">
                <span class="font-bold text-red-800">{{ __('Forgot Password?') }}</span>
                <button type="button"
                        x-data
                        class="font-semibold text-red-800 hover:underline focus:outline-none"
                        x-on:click="$dispatch('open-modal', 'reset-instructions')">
                    {{ __('Reset Password.') }}
                </button>
            </div>

            {{-- Remember me (kept: Breeze supports it without backend changes) --}}
            <label for="remember_me" class="mt-3 flex items-center">
                <input id="remember_me" type="checkbox" name="remember" class="rounded border-gray-300 text-brand shadow-sm focus:ring-brand">
                <span class="ms-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
            </label>

            <button type="submit"
                    class="mt-4 w-full inline-flex items-center justify-center px-4 py-3 bg-brand text-white font-bold text-base rounded-md hover:bg-brand/90 focus:outline-none focus:ring-2 focus:ring-brand focus:ring-offset-2 transition ease-in-out duration-150">
                {{ __('Log In Account') }}
            </button>

            {{-- Divider: thin line, then lowercase label centered below the line --}}
            <div class="mt-5">
                <div class="border-t border-gray-300"></div>
                <p class="mt-3 text-center text-xs text-gray-400">{{ __('or continue with:') }}</p>
            </div>

            {{-- Social icons - visual placeholders only (no OAuth logic, not links) --}}
            <div class="mt-3 flex items-center justify-center gap-6">
                {{-- TODO(manual): replace the three placeholder icons with the real provider icons from the mockup --}}
                <span class="text-gray-400" aria-hidden="true">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                </span>
                <span class="text-gray-400" aria-hidden="true">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                    </svg>
                </span>
                <span class="text-gray-400" aria-hidden="true">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0zM3.6 9h16.8M3.6 15h16.8M12 3a15 15 0 000 18 15 15 0 000-18z" />
                    </svg>
                </span>
            </div>

            {{-- Terms notice (unchecked by default, not required) --}}
            <div class="mt-6 flex items-start gap-2">
                <input type="checkbox" id="terms" class="mt-0.5 rounded border-gray-300 text-red-900 shadow-sm focus:ring-red-900">
                <label for="terms" class="text-xs italic text-gray-500">
                    By signing in, you agree to the Gordon College Marketplace
                    {{-- TODO(manual): replace # with the real Privacy Statement / Terms of Service URLs --}}
                    <a href="#" class="font-bold not-italic hover:text-brand">Privacy Statement</a> and
                    <a href="#" class="font-bold not-italic hover:text-brand">Terms of Service</a>.
                </label>
            </div>
        </form>
    </div>

    {{-- Reset Password instructions modal (self-contained Alpine component; content is placeholder) --}}
    <x-auth.reset-modal />
</x-guest-layout>
