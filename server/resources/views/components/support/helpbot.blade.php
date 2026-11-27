@php
    $bot = app(\App\Services\Support\HelpbotService::class)->payload() + ["csrfToken" => csrf_token()];
@endphp

@once
    @push('styles')
        <style>
            :root {
                --helpbot-launcher-bottom: calc(4.5rem + env(safe-area-inset-bottom, 0px) + 0.75rem);
                --back-to-top-bottom: calc(4.5rem + env(safe-area-inset-bottom, 0px) + 5rem);
            }

            @media (min-width: 640px) {
                :root {
                    --helpbot-launcher-bottom: 1.5rem;
                    --back-to-top-bottom: 6.5rem;
                }
            }
        </style>
    @endpush
@endonce

<div class="contents"
     x-data="helpbot(@js($bot))"
     @open-helpbot.window="openPanel($event)"
     @keydown.escape.window="closePanel()">

    {{-- Teleport to <body> so the about-card's backdrop-filter cannot trap the fixed launcher/panel. --}}
    <template x-teleport="body">
        <div class="contents">

    {{-- Launcher --}}
    <button type="button"
            x-ref="launcher"
            data-helpbot-launcher
            x-show="!open"
            x-cloak
            @click="openPanel()"
            style="bottom: var(--helpbot-launcher-bottom, 1.5rem);"
            class="fixed right-3 z-[55] inline-flex h-14 w-14 items-center justify-center rounded-full bg-brand text-white shadow-lg ring-1 ring-black/5 transition-all duration-200 motion-reduce:transition-none hover:bg-brand/90 active:scale-95 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand focus-visible:ring-offset-2 sm:right-6"
            aria-label="Open GC Campus Helpbot"
            aria-haspopup="dialog"
            :aria-expanded="open ? 'true' : 'false'">
        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h8M8 14h5m-9 6V6a2 2 0 012-2h12a2 2 0 012 2v10a2 2 0 01-2 2H8l-4 4z" />
        </svg>
    </button>

    {{-- Panel --}}
    <section x-show="open"
             x-cloak
             x-ref="panel"
             data-helpbot-panel
             tabindex="-1"
             role="dialog"
             aria-modal="false"
             aria-label="GC Campus Helpbot"
             :style="panelStyle"
             x-transition:enter="transition duration-200 ease-out motion-reduce:transition-none"
             x-transition:enter-start="opacity-0 translate-y-2 sm:translate-y-0 sm:scale-95"
             x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
             x-transition:leave="transition duration-150 ease-in motion-reduce:transition-none"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 translate-y-2 sm:translate-y-0"
             class="fixed inset-0 z-[80] flex h-[100dvh] w-full flex-col overflow-hidden bg-white shadow-2xl ring-1 ring-black/5 outline-none sm:inset-auto sm:bottom-6 sm:right-6 sm:h-[min(560px,calc(100dvh_-_7rem))] sm:w-[380px] sm:rounded-2xl">

        {{-- Header --}}
        <header class="safe-top flex shrink-0 items-center gap-3 bg-brand px-4 py-3 text-white">
            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-white text-sm font-extrabold tracking-tight text-brand" aria-hidden="true">GC</span>
            <div class="min-w-0 flex-1">
                <h2 id="helpbot-title" class="truncate text-sm font-bold">GC Campus Helpbot</h2>
                <p class="truncate text-[11px] font-medium text-white/80">
                    Automated campus assistant
                </p>
            </div>
            <button type="button"
                    @click="resetConversation()"
                    class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-full text-white transition-colors duration-200 motion-reduce:transition-none hover:bg-white/10 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white"
                    aria-label="Start over">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 11a8 8 0 11-2.34-5.66M20 4v6h-6" />
                </svg>
            </button>
            <button type="button"
                    @click="closePanel()"
                    class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-full text-white transition-colors duration-200 motion-reduce:transition-none hover:bg-white/10 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white"
                    aria-label="Close helpbot">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </header>

        {{-- Conversation --}}
        <div class="relative min-h-0 flex-1">
            <div x-ref="thread"
                 data-helpbot-thread
                 @scroll="onThreadScroll()"
                 tabindex="0"
                 class="absolute inset-0 space-y-3 overflow-y-auto overscroll-contain bg-gray-50 px-4 py-4 outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-brand/40"
                 aria-live="polite"
                 aria-label="Conversation with GC Campus Helpbot">
            <template x-for="message in messages" :key="message.id">
                <div class="flex w-full flex-col" :class="message.from === 'me' ? 'items-end' : 'items-start'">
                    <div class="flex w-full gap-2" :class="message.from === 'me' ? 'justify-end' : 'justify-start'">
                        <span x-show="message.from !== 'me'" x-cloak
                              class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-brand text-[11px] font-extrabold tracking-tight text-white"
                              aria-hidden="true">GC</span>
                        <div class="max-w-[85%] rounded-2xl px-3.5 py-2.5 text-sm leading-relaxed shadow-sm"
                             :class="message.from === 'me' ? 'rounded-br-md bg-brand text-white' : 'rounded-bl-md border border-gray-200 bg-white text-gray-800'">
                            <p class="whitespace-pre-line break-words" x-text="message.body"></p>
                            <div x-show="message.actions && message.actions.length" x-cloak class="mt-2 flex flex-wrap gap-2">
                                <template x-for="action in message.actions" :key="action.label">
                                    <a :href="action.href"
                                       class="inline-flex min-h-[44px] items-center justify-center rounded-full border border-brand/40 bg-white px-3.5 py-2 text-[13px] font-bold text-brand transition-colors duration-200 motion-reduce:transition-none hover:bg-brand-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand"
                                       x-text="action.label"></a>
                                </template>
                            </div>
                        </div>
                    </div>
                    <span class="mt-1 px-1 text-[11px] font-medium text-gray-600"
                          :class="message.from === 'me' ? 'text-right' : 'text-left pl-10'"
                          x-text="message.time"></span>
                </div>
            </template>

            {{-- Greeting chips live in the thread, directly under the greeting. --}}
            <div x-show="showInitialChips" x-cloak class="ml-10 flex flex-wrap gap-2">
                <template x-for="question in payload.quickReplies" :key="question">
                    <button type="button"
                            @click="ask(question)"
                            class="inline-flex items-center min-h-[44px] rounded-full border border-brand/20 bg-brand-50 px-3 py-1.5 text-left text-[13px] font-semibold text-brand transition-colors duration-200 motion-reduce:transition-none hover:bg-brand-100 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand"
                            x-text="question"></button>
                </template>
            </div>

            <div x-show="typing" x-cloak class="flex w-fit items-center gap-2" aria-label="Helpbot is typing">
                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-brand text-[11px] font-extrabold tracking-tight text-white" aria-hidden="true">GC</span>
                <span class="flex items-center gap-1.5 rounded-2xl rounded-bl-md border border-gray-200 bg-white px-3.5 py-3 shadow-sm">
                    <span class="h-1.5 w-1.5 rounded-full bg-gray-500 motion-safe:animate-bounce"></span>
                    <span class="h-1.5 w-1.5 rounded-full bg-gray-500 motion-safe:animate-bounce [animation-delay:120ms]"></span>
                    <span class="h-1.5 w-1.5 rounded-full bg-gray-500 motion-safe:animate-bounce [animation-delay:240ms]"></span>
                </span>
            </div>
            </div>

            <button type="button"
                    x-show="unread"
                    x-cloak
                    @click="jumpToLatest()"
                    class="absolute bottom-3 left-1/2 z-10 inline-flex min-h-[44px] -translate-x-1/2 items-center gap-1 rounded-full border border-brand/20 bg-white px-3 text-[13px] font-bold text-brand shadow-lg transition-opacity duration-150 motion-reduce:transition-none focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand"
                    aria-label="Jump to latest message">
                New message
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m-6-6 6 6 6-6" />
                </svg>
            </button>
        </div>

        {{-- Suggested strip stays above the composer; only unused questions remain. --}}
        <div x-show="showStrip" x-cloak class="shrink-0 border-t border-gray-100 bg-white px-3 pb-2 pt-2">
            <p class="mb-1.5 text-xs font-semibold uppercase tracking-wide text-gray-600">Suggested</p>
            <div class="edge-fade scrollbar-hide flex gap-2 overflow-x-auto pb-1">
                <template x-for="question in stripSuggestions" :key="question">
                    <button type="button"
                            @click="ask(question)"
                            class="inline-flex items-center justify-center min-h-[44px] shrink-0 whitespace-nowrap rounded-full border border-brand/20 bg-brand-50 px-3 text-[13px] font-semibold text-brand transition-colors duration-200 motion-reduce:transition-none hover:bg-brand-100 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand"
                            x-text="question"></button>
                </template>
            </div>
        </div>

        {{-- Error --}}
        <div x-show="error" x-cloak class="flex shrink-0 items-center justify-between gap-2 border-t border-red-100 bg-red-50 px-4 py-2 text-xs font-medium text-red-700">
            <span x-text="error"></span>
            <button type="button" @click="retry()" class="inline-flex items-center justify-center min-h-[44px] shrink-0 rounded-full px-3 font-bold underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-red-500">Try again</button>
        </div>

        {{-- Composer --}}
        <form @submit.prevent="send()" class="shrink-0 border-t border-gray-100 bg-white px-3 pt-2">
            <label for="helpbot-input" class="sr-only">Ask the GC Campus Helpbot</label>
            <div x-show="remaining <= 50" x-cloak class="px-1 pb-1 text-right text-[11px] font-medium text-gray-600">
                <span x-text="remaining"></span> characters left
            </div>
            <div class="safe-bottom flex items-end gap-2 pb-3">
                <textarea id="helpbot-input"
                          data-helpbot-input
                          x-ref="input"
                          x-model="draft"
                          @input="resizeComposer()"
                          @keydown="onKeydown($event)"
                          rows="1"
                          enterkeyhint="send"
                          autocomplete="off"
                          maxlength="300"
                          placeholder="Ask about accounts, orders, or meetups"
                          class="max-h-[116px] min-h-[44px] w-full resize-none rounded-2xl border border-gray-200 bg-gray-50 px-4 py-2.5 text-base leading-6 text-gray-900 outline-none transition-colors duration-200 motion-reduce:transition-none focus:border-brand focus:bg-white focus:ring-2 focus:ring-brand/30 sm:text-sm"></textarea>
                <button type="submit"
                        :disabled="!canSend"
                        :aria-disabled="canSend ? 'false' : 'true'"
                        aria-disabled="true"
                        :class="canSend ? 'bg-brand text-white shadow-sm hover:bg-brand/90 focus-visible:ring-brand' : 'bg-gray-200 text-gray-500'"
                        class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-full transition-all duration-200 motion-reduce:transition-none active:scale-95 disabled:cursor-not-allowed focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-offset-2"
                        aria-label="Send message">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M22 2 11 13M22 2l-7 20-4-9-9-4 20-7z" />
                    </svg>
                </button>
            </div>
        </form>

        {{-- Footnote --}}
        <p class="shrink-0 border-t border-gray-100 bg-white px-4 pb-2 pt-1 text-center text-xs leading-snug text-gray-700">
            Automated assistant. For account issues, use
            <a href="{{ route('support.contact', [], false) }}" class="font-semibold text-brand underline underline-offset-2 hover:text-brand/80">Contact Us</a>.
        </p>
    </section>
        </div>
    </template>
</div>
