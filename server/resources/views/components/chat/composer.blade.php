{{-- Shared chat composer. Expects the chat() scope plus: inputId, name (used for the aria-label). --}}

<div class="shrink-0 border-t border-gray-100 p-2 bg-white">
    <div class="flex items-center gap-1.5">
        <button type="button" class="inline-flex h-11 w-11 sm:h-9 sm:w-9 items-center justify-center rounded-full text-gray-500 hover:bg-gray-100 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand" @click="notice = 'Sending files is not available yet.'" aria-label="Attach a file">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        </button>
        <button type="button" class="inline-flex h-11 w-11 sm:h-9 sm:w-9 items-center justify-center rounded-full text-gray-500 hover:bg-gray-100 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand" @click="notice = 'Sending photos is not available yet.'" aria-label="Attach an image">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 16M8 8h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
        </button>
        <label class="sr-only" :for="inputId">Message</label>
        <textarea :id="inputId" rows="1" x-model="draft"
                  @keydown="onComposerKeydown"
                  placeholder="Aa"
                  :aria-label="name ? 'Message ' + name : 'Message'"
                  class="min-w-0 flex-1 resize-none rounded-2xl bg-gray-100 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand max-h-32"></textarea>
        <button type="button" class="inline-flex h-11 w-11 sm:h-9 sm:w-9 items-center justify-center rounded-full text-gray-500 hover:bg-gray-100 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand" @click="insertEmoji()" aria-label="Insert emoji">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </button>
        {{-- Like button while empty; Send once there is text. --}}
        <button type="button" x-show="!canSend()"
                class="inline-flex h-11 w-11 sm:h-9 sm:w-9 items-center justify-center rounded-full text-brand hover:bg-brand/10 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand" @click="toggleLike()" aria-label="Send a thumbs up">
            <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M2 21h2c.55 0 1-.45 1-1v-9c0-.55-.45-1-1-1H2m20-2c0-1.1-.9-2-2-2h-6.31l.95-4.57c.05-.56-.2-1.11-.65-1.46C13.56 3.38 12.76 3 11.83 3c-.62 0-1.21.34-1.57.9L7.5 9H4a2 2 0 00-2 2v9a2 2 0 002 2h16c1.1 0 2-.9 2-2v-2z"></path></svg>
        </button>
        <button type="button" x-show="canSend()" x-cloak
                class="inline-flex h-11 w-11 sm:h-9 sm:w-9 items-center justify-center rounded-full text-brand hover:bg-brand/10 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand" @click="send()" aria-label="Send message">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
        </button>
    </div>
    {{-- Notice area (send errors, attach/image feedback) --}}
    <p x-show="notice" x-cloak class="mt-1 text-[10px] text-brand font-medium" x-text="notice" role="status"></p>
</div>
