<x-guest-layout>
    <div x-data="{ userType: @js(old('user_type', 'student')) }">
    <form method="POST" action="{{ route('register') }}">
        @csrf

        @if ($errors->any())
            <div role="alert" class="mb-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-800">
                {{ $errors->first() }}
            </div>
        @endif

        <!-- Name (stored as first_name + last_name) -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <x-input-label for="first_name" :value="__('First Name')" />
                <x-text-input id="first_name" class="block mt-1 h-11 w-full rounded-lg border-0 bg-gray-100 px-3 text-base focus:ring-brand focus:border-brand" type="text" name="first_name" :value="old('first_name')" maxlength="20" required autofocus autocomplete="given-name" />
                <x-input-error :messages="$errors->get('first_name')" class="mt-2" />
            </div>
            <div>
                <x-input-label for="last_name" :value="__('Last Name')" />
                <x-text-input id="last_name" class="block mt-1 h-11 w-full rounded-lg border-0 bg-gray-100 px-3 text-base focus:ring-brand focus:border-brand" type="text" name="last_name" :value="old('last_name')" maxlength="20" required autocomplete="family-name" />
                <x-input-error :messages="$errors->get('last_name')" class="mt-2" />
            </div>
        </div>

        <!-- Account type (users.user_type) -->
        <div class="mt-4">
            <x-input-label for="user_type" :value="__('I am a')" />
            <select id="user_type" name="user_type" x-model="userType" required class="block mt-1 h-11 w-full rounded-lg border-0 bg-gray-100 px-3 text-base focus:ring-brand focus:border-brand">
                <option value="student" @selected(old('user_type', 'student') === 'student')>Student</option>
                <option value="faculty" @selected(old('user_type') === 'faculty')>Faculty</option>
                <option value="vendor" @selected(old('user_type') === 'vendor')>Partner Vendor</option>
            </select>
            <x-input-error :messages="$errors->get('user_type')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div class="mt-4">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 h-11 w-full rounded-lg border-0 bg-gray-100 px-3 text-base focus:ring-brand focus:border-brand" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <p x-show="userType !== 'vendor'" class="mt-1 text-sm text-gray-600">Use your @gordoncollege.edu.ph email. Partner vendors can request access.</p>
            <p x-show="userType === 'vendor'" x-cloak class="mt-1 text-sm text-gray-600">Use your personal or business email. @gordoncollege.edu.ph emails cannot register as Partner Vendors.</p>
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1 h-11 w-full rounded-lg border-0 bg-gray-100 px-3 text-base focus:ring-brand focus:border-brand"
                            type="password"
                            name="password"
                            required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />

            <x-text-input id="password_confirmation" class="block mt-1 h-11 w-full rounded-lg border-0 bg-gray-100 px-3 text-base focus:ring-brand focus:border-brand"
                            type="password"
                            name="password_confirmation" required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('login') }}">
                {{ __('Already registered?') }}
            </a>

            <x-primary-button class="ms-4">
                {{ __('Register') }}
            </x-primary-button>
        </div>
    </form>

    <div class="mt-5">
        <div class="border-t border-gray-300"></div>
        <p class="mt-3 text-center text-xs text-gray-400">{{ __('or continue with:') }}</p>
    </div>

    <div class="mt-3">
        <a href="{{ route('auth.google.redirect') }}"
           :href="@js(route('auth.google.redirect')) + '?user_type=' + encodeURIComponent(userType)"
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
    </div>
</x-guest-layout>

