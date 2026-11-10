{{-- NOT WIRED YET: floating chat panel for the profile Messages tab. Needs a parent Alpine scope (active, minimized, draft, send(), close()). Do not delete. --}}
<template x-teleport="body">
    <div
        x-show="active"
        x-cloak
        x-transition:enter="transition ease-out duration-150 motion-reduce:transition-none"
        x-transition:enter-start="opacity-0 translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-100 motion-reduce:transition-none"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 translate-y-2"
        :class="minimized ? 'h-12' : 'h-[100dvh] sm:h-[455px]'"
        class="fixed inset-0 sm:inset-auto sm:bottom-0 sm:right-6 sm:w-[328px] z-50 flex flex-col rounded-none sm:rounded-t-xl bg-white shadow-2xl ring-1 ring-gray-200 transition-[height] duration-200 motion-reduce:transition-none overflow-hidden"
        role="dialog"
        :aria-label="active ? 'Chat with ' + active.name : 'Chat'"
    >
        <div class="flex h-12 shrink-0 items-center gap-2 border-b border-gray-200 px-3">
            <button type="button" class="inline-flex h-11 w-11 items-center justify-center rounded-full text-brand hover:bg-brand/10 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand/40 sm:hidden" @click="close()" aria-label="Back">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
            </button>
            <button type="button" class="hidden min-w-0 flex-1 items-center gap-2 rounded-full px-1 text-left hover:bg-brand/10 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand/40 sm:flex" @click="minimized = !minimized" :aria-label="minimized ? 'Expand chat' : 'Minimize chat'">
                <span class="h-8 w-8 shrink-0 rounded-full bg-gray-200"></span>
                <span class="truncate font-semibold text-gray-900" x-text="active ? active.name : ''"></span>
            </button>
            <div class="ml-auto flex items-center gap-1">
                <button type="button" class="hidden h-8 w-8 items-center justify-center rounded-full text-brand hover:bg-brand/10 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand/40 sm:inline-flex" @click="minimized = !minimized" aria-label="Minimize chat">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path></svg>
                </button>
                <button type="button" class="inline-flex h-11 w-11 items-center justify-center rounded-full text-brand hover:bg-brand/10 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand/40 sm:h-8 sm:w-8" @click="close()" aria-label="Close chat">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
        </div>

        <div x-show="!minimized" class="flex min-h-0 flex-1 flex-col">
            <div x-ref="thread" class="flex-1 space-y-2 overflow-y-auto px-3 py-3" aria-live="polite">
                <div class="mx-auto w-fit rounded-full bg-gray-100 px-3 py-1 text-xs text-gray-500">Messages in this chat are deleted after 30 days.</div>
                <template x-for="m in (active ? active.messages : [])" :key="m.id">
                    <div :class="m.from === 'me' ? 'flex justify-end' : 'flex justify-start'">
                        <div
                            class="max-w-[75%] break-words rounded-2xl px-3 py-2 text-sm"
                            :class="m.from === 'me' ? 'bg-brand text-white rounded-br-md' : 'bg-gray-100 text-gray-900 rounded-bl-md'"
                            :title="m.at"
                            x-text="m.body"
                        ></div>
                    </div>
                </template>
            </div>

            <div class="border-t border-gray-200 p-2">
                <div class="flex items-center gap-2">
                    <button type="button" disabled title="Coming soon" aria-label="Attach image" class="inline-flex h-11 w-11 items-center justify-center rounded-full text-gray-400 disabled:cursor-not-allowed disabled:opacity-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand/40 sm:h-8 sm:w-8">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 16m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    </button>
                    <label for="chat-draft" class="sr-only">Message</label>
                    <input id="chat-draft" type="text" x-ref="draftInput" x-model="draft" @keydown.enter.prevent="send()" placeholder="Aa" class="min-w-0 flex-1 rounded-full bg-gray-100 px-4 py-2 text-base focus:outline-none focus:ring-2 focus:ring-brand/30 sm:text-sm" />
                    <button type="button" @click="send()" :disabled="!draft.trim()" aria-label="Send message" class="inline-flex h-11 w-11 items-center justify-center rounded-full text-brand hover:bg-brand/10 disabled:opacity-40 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand/40 sm:h-8 sm:w-8">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>
