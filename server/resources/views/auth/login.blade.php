<x-guest-layout>
    <div class="flex flex-col items-center text-center mb-8">
        {{-- TODO(manual): replace with the final brand logo asset --}}
        <x-application-logo class="w-20 h-20 fill-current text-brand mb-4" />
        {{-- TODO(manual): confirm the exact heading wording shown in the mockup --}}
        <h1 class="text-3xl font-bold text-gray-900">Welcome Back</h1>
        <p class="text-gray-600 mt-2 max-w-sm mx-auto">
            Access the Gordon College marketplace to buy, sell items safely within our campus community. Enter your institutional credentials information below to get started.
        </p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div class="mb-4">
            <x-input-label for="email" :value="__('Domain Email Account')" />
            <div class="relative mt-1">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                </div>
                <x-text-input id="email" class="block pl-10 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            </div>
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4 mb-6">
            <x-input-label for="password" :value="__('Password')" />
            <div class="relative mt-1" x-data="{ show: false }">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                    </svg>
                </div>
                <x-text-input id="password" class="block pl-10 w-full"
                                type="password"
                                x-bind:type="show ? 'text' : 'password'"
                                name="password"
                                required autocomplete="current-password" />
                <button type="button"
                        class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-brand"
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

        <div class="flex items-center justify-between mb-6">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" name="remember" class="rounded border-gray-300 text-brand shadow-sm focus:ring-brand">
                <span class="ms-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
            </label>
            <a class="text-sm text-brand font-semibold hover:underline" href="{{ route('password.instructions') }}">
                Forgot Password? Reset Password.
            </a>
        </div>

        <x-primary-button class="w-full justify-center py-3 text-lg">
            Log In Account
        </x-primary-button>

        <div class="relative my-8">
            <div class="absolute inset-0 flex items-center"><span class="w-full border-t border-gray-300"></span></div>
            <div class="relative flex justify-center text-xs uppercase"><span class="bg-white px-2 text-gray-500">or continue with:</span></div>
        </div>

        <div class="flex justify-center space-x-4 mb-8">
            {{-- TODO(manual): wire real social login buttons or remove - placeholders from the mockup --}}
            <div class="p-2 border rounded-full hover:bg-gray-50 cursor-pointer transition-colors">
                <div class="w-6 h-6 bg-gray-200 rounded-full"></div>
            </div>
            <div class="p-2 border rounded-full hover:bg-gray-50 cursor-pointer transition-colors">
                <div class="w-6 h-6 bg-gray-200 rounded-full"></div>
            </div>
            <div class="p-2 border rounded-full hover:bg-gray-50 cursor-pointer transition-colors">
                <div class="w-6 h-6 bg-gray-200 rounded-full"></div>
            </div>
        </div>

        <div class="flex items-start space-x-2 text-xs text-gray-500 mb-6">
            <input type="checkbox" class="mt-1 rounded border-gray-300 text-brand shadow-sm focus:ring-brand" id="terms">
            <label for="terms">
                By signing in, you agree to the Gordon College Marketplace
                {{-- TODO(manual): replace # with the real Privacy Statement / Terms of Service URLs --}}
                <a href="#" class="underline hover:text-brand">Privacy Statement</a> and
                <a href="#" class="underline hover:text-brand">Terms of Service</a>. Click to continue.
            </label>
        </div>
    </form>
</x-guest-layout>
