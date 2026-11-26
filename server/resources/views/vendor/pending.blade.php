<x-main-layout>
    <div class="mx-auto max-w-xl px-4 py-16 text-center">
        <p class="text-xs font-semibold uppercase tracking-wider text-brand">Vendor Hub</p>
        <h1 class="mt-2 text-2xl font-bold text-gray-900">Your vendor account is waiting for approval</h1>
        <p class="mt-3 text-sm text-gray-600">
            Thanks for signing up, {{ $user->first_name }}. A GCfy admin reviews every outside vendor before
            they can sell on campus. You'll be able to open the Vendor Hub as soon as your account is approved.
        </p>
        <p class="mt-2 text-sm text-gray-500">Current status: <span class="font-semibold capitalize">{{ $user->status }}</span></p>
        <a href="{{ route('home') }}" class="mt-6 inline-block rounded-lg bg-brand px-4 py-2 text-sm font-semibold text-white hover:opacity-90">Back to home</a>
    </div>
</x-main-layout>
