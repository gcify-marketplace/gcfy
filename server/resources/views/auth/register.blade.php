<x-guest-layout>
    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name (stored as first_name + last_name) -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <x-input-label for="first_name" :value="__('First Name')" />
                <x-text-input id="first_name" class="block mt-1 h-11 w-full rounded-lg border-0 bg-gray-100 px-3 text-base focus:ring-brand focus:border-brand" type="text" name="first_name" :value="old('first_name')" required autofocus autocomplete="given-name" />
                <x-input-error :messages="$errors->get('first_name')" class="mt-2" />
            </div>
            <div>
                <x-input-label for="last_name" :value="__('Last Name')" />
                <x-text-input id="last_name" class="block mt-1 h-11 w-full rounded-lg border-0 bg-gray-100 px-3 text-base focus:ring-brand focus:border-brand" type="text" name="last_name" :value="old('last_name')" required autocomplete="family-name" />
                <x-input-error :messages="$errors->get('last_name')" class="mt-2" />
            </div>
        </div>

        <!-- Account type (users.user_type) -->
        <div class="mt-4">
            <x-input-label for="user_type" :value="__('I am a')" />
            <select id="user_type" name="user_type" required class="block mt-1 h-11 w-full rounded-lg border-0 bg-gray-100 px-3 text-base focus:ring-brand focus:border-brand">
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
            <p class="mt-1 text-sm text-gray-600">Use your @gordoncollege.edu.ph email. Partner vendors can request access.</p>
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
</x-guest-layout>

