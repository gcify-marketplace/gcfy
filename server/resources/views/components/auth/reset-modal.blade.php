@php
    $contactEmail = 'webadmin@gordoncollege.edu.ph';
    // Intro is split around the contact email so it can be rendered bold inline.
    $introBefore = 'For password reset requests and other reports for both GC Systems and Google Workspace account, kindly send an email to';
    $introAfter  = 'using your domain email account or your registered alternate email account (personal) with the following format:';
    $items  = [
        ['label' => 'Subject:', 'text' => 'Password RESET Request for [GCES/GCLAMP/Google Account] (or the issue that you want to resolve)'],
        ['label' => 'Student Number:', 'text' => '[your student number]'],
        ['label' => "Student's Name (LN, FN MI):", 'text' => '[lastname, firstname, middle initial]'],
        ['label' => 'Reason:', 'text' => '[state your reason here]'],
        ['label' => 'Note:', 'text' => 'Attach a clear and verifiable screenshot/s of the reported issue.'],
    ];
    $outro  = 'Once verified, you will receive an email that contains the new account credentials. Only those emails that used the GC domain account or the registered alternate email account (personal email account that you registered using GCES) will be processed online. Otherwise, proceed to the MIS office (3rd floor, Rm. 302) to process your request.';
@endphp

{{-- Reset Password instructions modal. Standalone Alpine component (does not reuse Breeze x-modal).
     Opened by any trigger dispatching: $dispatch('open-modal', 'reset-instructions') --}}
<div
    x-data="{ open: false }"
    x-effect="open ? document.body.classList.add('overflow-hidden') : document.body.classList.remove('overflow-hidden')"
    @open-modal.window="if ($event.detail === 'reset-instructions') open = true"
    @keydown.escape.window="open = false"
>
    <template x-teleport="body">
        <div
            x-show="open"
            x-cloak
            class="fixed inset-0 z-50 flex items-end sm:items-center justify-center p-0 sm:p-6"
        >
            {{-- Backdrop: light frosted (not dark) --}}
            <div
                x-show="open"
                x-transition:enter="transition ease-out duration-200 motion-reduce:transition-none"
                x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100"
                x-transition:leave="transition ease-in duration-200 motion-reduce:transition-none"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                class="fixed inset-0 bg-white/50 backdrop-blur-sm"
                @click="open = false"
                aria-hidden="true"
            ></div>

            {{-- Card --}}
            <div
                x-show="open"
                x-cloak
                x-transition:enter="transition ease-out duration-300 motion-reduce:transition-none"
                x-transition:enter-start="opacity-0 translate-y-8 scale-95"
                x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                x-transition:leave="transition ease-in duration-200 motion-reduce:transition-none"
                x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                x-transition:leave-end="opacity-0 translate-y-4 scale-95"
                class="relative z-10 flex h-[100dvh] w-full flex-col overflow-y-auto bg-white shadow-xl border-b-4 border-brand rounded-t-3xl sm:h-auto sm:max-h-[90vh] sm:max-w-xl sm:rounded-3xl p-5 sm:p-8"
                role="dialog"
                aria-modal="true"
                aria-labelledby="reset-instructions-title"
            >
                {{-- Header --}}
                <div class="flex items-start justify-between gap-4">
                    <div class="flex items-center gap-3">
                        {{-- Icon: rounded-square placeholder --}}
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-brand/10 text-brand" aria-hidden="true">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                        </span>
                        <h2 id="reset-instructions-title" class="text-lg font-bold text-gray-900">{{ __('Instructions') }}</h2>
                    </div>

                    <button type="button"
                            class="flex h-11 w-11 shrink-0 items-center justify-center rounded-lg border border-gray-300 text-gray-500 hover:text-brand focus:outline-none focus:ring-2 focus:ring-brand"
                            @click="open = false"
                            aria-label="Close">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                {{-- Body (placeholder copy) --}}
                <div class="mt-5 text-base leading-relaxed text-gray-800">
                    <p>{{ $introBefore }} <span class="font-bold">{{ $contactEmail }}</span> {{ $introAfter }}</p>

                    <ul class="mt-4 list-disc space-y-2 pl-5">
                        @foreach ($items as $item)
                            <li><span class="font-bold">{{ $item['label'] }}</span> {{ $item['text'] }}</li>
                        @endforeach
                    </ul>

                    <p class="mt-4">{{ $outro }}</p>
                </div>
            </div>
        </div>
    </template>
</div>
