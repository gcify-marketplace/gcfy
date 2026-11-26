<x-guest-layout>
    {{-- Step 3 of registration: the email link was clicked. --}}
    @php $vendorWaiting = $user->user_type === 'vendor' && $user->status === 'pending'; @endphp

    <div class="flex flex-col">
        <div class="shrink-0 w-96 max-w-full overflow-hidden" style="aspect-ratio: 1080 / 239;">
            <img src="{{ asset('images/auth/LogInTag.png') }}" alt="GCfy" decoding="async" class="w-full h-auto" style="margin-top: -38.8%;">
        </div>

        <div class="mt-6 flex h-12 w-12 items-center justify-center rounded-full bg-green-50 text-green-700" aria-hidden="true">
            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
        </div>

        <h1 class="mt-4 text-2xl font-bold text-gray-900">Email verified</h1>

        @if ($vendorWaiting)
            <p class="mt-2 text-sm text-gray-600">
                Thanks, {{ $user->first_name }}! Your email is confirmed. A GCfy admin still needs to approve your
                <span class="font-semibold">Partner Vendor</span> account. You can browse the marketplace in the meantime;
                the Vendor Hub opens once you're approved.
            </p>
        @else
            <p class="mt-2 text-sm text-gray-600">
                Welcome to GCfy, {{ $user->first_name }}! Your account is now active. You can buy, sell and message
                other members of the Gordon College community.
            </p>
        @endif

        <a href="{{ route('home') }}"
           class="mt-6 w-full inline-flex items-center justify-center px-4 py-3 bg-brand text-white font-bold text-base rounded-md hover:bg-brand/90 focus:outline-none focus:ring-2 focus:ring-brand focus:ring-offset-2 transition ease-in-out duration-150">
            Continue to GCfy
        </a>
        <a href="{{ route('profile.edit') }}" class="mt-3 text-center text-sm font-semibold text-red-800 hover:underline">Complete your profile</a>
    </div>
</x-guest-layout>
