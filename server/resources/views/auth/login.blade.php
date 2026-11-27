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

        @if (session('account_suspended'))
            <div role="alert" class="mt-4 rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900">
                <p class="font-bold">Account Suspended</p>
                <p class="mt-1 text-xs leading-relaxed text-amber-800">
                    Need help or believe this suspension was a mistake? You can submit an appeal to GCfy Support without logging in.
                </p>
                <a href="{{ route('support.contact', array_filter(['subject' => 'Account Suspension Appeal', 'email' => session('suspended_email')])) }}"
                   class="mt-3 inline-flex items-center justify-center rounded-lg bg-brand px-4 py-2 text-xs font-bold text-white shadow-sm transition hover:bg-brand/90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand focus-visible:ring-offset-2">
                    {{ __('Contact Support / Submit Appeal') }}
                </a>
            </div>
        @endif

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

            {{-- Remember me + Forgot Password? on one aligned utility row --}}
            <div class="mt-3 flex flex-wrap items-center justify-between gap-x-3 gap-y-2 text-sm">
                <label for="remember_me" class="inline-flex items-center cursor-pointer">
                    <input id="remember_me" type="checkbox" name="remember" class="rounded border-gray-300 text-brand shadow-sm focus:ring-brand">
                    <span class="ms-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
                </label>
                <button type="button"
                        x-data
                        x-on:click="$dispatch('open-modal', 'reset-instructions')"
                        class="text-sm font-semibold text-brand hover:underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand rounded">
                    {{ __('Forgot Password?') }}
                </button>
            </div>

            <button type="submit"
                    class="mt-4 w-full inline-flex items-center justify-center px-4 py-3 bg-brand text-white font-bold text-base rounded-md hover:bg-brand/90 focus:outline-none focus:ring-2 focus:ring-brand focus:ring-offset-2 transition ease-in-out duration-150">
                {{ __('Log In Account') }}
            </button>

            {{-- Divider: thin line, then lowercase label centered below the line --}}
            <div class="mt-5">
                <div class="border-t border-gray-300"></div>
                <p class="mt-3 text-center text-xs text-gray-400">{{ __('or continue with:') }}</p>
            </div>

            {{-- Continue with Google OAuth 2.0 --}}
            <div class="mt-3">
                <a href="{{ route('auth.google.redirect') }}"
                   class="min-h-[44px] w-full inline-flex items-center justify-center gap-3 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 shadow-sm hover:bg-gray-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand transition">
                    <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" aria-hidden="true">
                        <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" />
                        <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" />
                        <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l3.66-2.84z" />
                        <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" />
                    </svg>
                    <span>{{ __('Continue with Google') }}</span>
                </a>
            </div>

            {{-- Create account link --}}
            <p class="mt-5 text-center text-sm text-gray-600">
                {{ __("Don't have an account?") }}
                <a href="{{ route('register', array_filter(['redirect' => request()->query('redirect')])) }}"
                   class="font-semibold text-brand hover:underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand rounded">
                    {{ __('Create account') }}
                </a>
            </p>
        </form>
    </div>

    {{-- Reset Password instructions modal (self-contained Alpine component; content is placeholder) --}}
    <x-auth.reset-modal />
</x-guest-layout>
