<x-guest-layout>
    {{-- Step 2 of registration: "check your email". Same look as the login page. --}}
    <div class="flex flex-col">
        <div class="shrink-0 w-96 max-w-full overflow-hidden" style="aspect-ratio: 1080 / 239;">
            <img src="{{ asset('images/auth/LogInTag.png') }}" alt="GCfy" decoding="async" class="w-full h-auto" style="margin-top: -38.8%;">
        </div>

        <div class="mt-6 flex h-12 w-12 items-center justify-center rounded-full bg-brand/10 text-brand" aria-hidden="true">
            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
        </div>

        <h1 class="mt-4 text-2xl font-bold text-gray-900">Verify your email</h1>
        <p class="mt-2 text-sm text-gray-600">
            We sent a verification link to <span class="font-bold text-gray-900">{{ $email }}</span>.
            Open the email and click <span class="font-semibold">Verify Email Address</span> to activate your GCfy account.
        </p>

        @if (session('status') === 'verification-link-sent')
            <div class="mt-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm font-medium text-green-800" role="status">
                A new verification link has been sent to {{ $email }}.
            </div>
        @endif

        @if (session('status') === 'verification-send-failed')
            <div class="mt-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-800" role="alert">
                We couldn't send the email right now. Please try <span class="font-bold">Resend Verification Email</span> in a minute.
            </div>
        @endif

        <ul class="mt-4 space-y-1 text-xs text-gray-500">
            <li>• The link expires in {{ config('auth.verification.expire', 60) }} minutes.</li>
            <li>• Can't find it? Check your Spam or Promotions folder.</li>
            <li>• Until you verify, you can browse, but you can't buy, sell or open your account pages.</li>
        </ul>

        @if (app()->environment('local') && config('mail.default') === 'log')
            {{-- Developers only: with MAIL_MAILER=log no email is really sent. --}}
            <p class="mt-4 rounded-lg border border-amber-200 bg-amber-50 px-4 py-3 text-xs text-amber-800">
                <span class="font-bold">Local dev:</span> emails aren't sent (MAIL_MAILER=log). Copy the link from
                <code class="font-mono">server/storage/logs/laravel.log</code>.
            </p>
        @endif

        <form method="POST" action="{{ route('verification.send') }}" class="mt-6">
            @csrf
            <button type="submit"
                    class="w-full inline-flex items-center justify-center px-4 py-3 bg-brand text-white font-bold text-base rounded-md hover:bg-brand/90 focus:outline-none focus:ring-2 focus:ring-brand focus:ring-offset-2 transition ease-in-out duration-150">
                Resend Verification Email
            </button>
        </form>

        <form method="POST" action="{{ route('logout') }}" class="mt-4 text-center text-sm text-gray-600">
            @csrf
            Wrong email address?
            <button type="submit" class="font-semibold text-red-800 hover:underline focus:outline-none">Log out and register again.</button>
        </form>
    </div>
</x-guest-layout>
