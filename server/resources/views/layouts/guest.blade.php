<x-layouts.base>
    <div class="min-h-screen w-full bg-gray-100 relative overflow-hidden flex items-center justify-center p-4 sm:p-8">

        @if (\App\Models\User::devOverrideAllowed(auth()->user()))
            <x-layout.role-switcher />
        @endif

        {{-- Background decoration: soft brand-colored accents --}}
        <div class="absolute inset-0 pointer-events-none overflow-hidden z-0">
            <div class="absolute -top-24 -left-24 w-96 h-96 bg-brand opacity-10 rounded-full blur-3xl"></div>
            <div class="absolute -bottom-24 -right-24 w-96 h-96 bg-brand opacity-10 rounded-full blur-3xl"></div>
        </div>

        <div class="relative z-10 w-full max-w-5xl mx-auto rounded-[2rem] overflow-hidden shadow-2xl border-b-4 border-brand animate-fade-in-up touch-pan-y"
             x-data="authSwipe()"
             @touchstart="start($event)"
             @touchmove="move($event)"
             @touchend="end()"
             @touchcancel="end()">

            <div class="flex md:grid md:grid-cols-2 w-full" :style="trackStyle">

                <div class="w-full shrink-0 md:w-auto flex">
                    <x-auth.branding />
                </div>

                {{-- Form (desktop right column; shown first on mobile) --}}
                <div class="w-full shrink-0 md:w-auto bg-white flex flex-col justify-center items-start px-6 py-10 sm:px-12">
                    <div class="w-full max-w-md">
                        {{ $slot }}
                    </div>
                </div>

            </div>
        </div>
    </div>

    @stack('modals')
</x-layouts.base>