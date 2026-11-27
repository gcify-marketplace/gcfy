{{-- Shared chat composer. Expects the chatBox() scope (resources/js/alpine/chat.js) plus: inputId, name (aria-label).
     Enter sends, Shift+Enter adds a line, the box grows with the text, the emoji picker inserts at the caret.
     No file / photo sending: GCfy chats are text-only (messages.body), so there are no dead attach buttons. --}}

<div class="relative shrink-0 border-t border-gray-100 bg-white p-2" @click.outside="emojiOpen = false">
    {{-- Emoji picker (opens above the box) --}}
    <div x-show="emojiOpen" x-cloak x-transition.opacity.duration.150ms
         class="absolute bottom-full left-2 right-2 z-30 mb-2 overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-xl"
         role="dialog" aria-label="Emoji picker">
        <div class="flex gap-1 border-b border-gray-100 px-2 pt-2" role="tablist" aria-label="Emoji groups">
            <template x-if="recentEmojis.length">
                <button type="button" role="tab" @click="emojiGroup = 'recent'" :aria-selected="emojiGroup === 'recent'" title="Recent"
                        class="rounded-t-lg px-2 pb-1.5 pt-1 text-base transition" :class="emojiGroup === 'recent' ? 'bg-brand/10' : 'opacity-60 hover:opacity-100'">🕘</button>
            </template>
            <template x-for="group in emojiGroups" :key="group.key">
                <button type="button" role="tab" @click="emojiGroup = group.key" :aria-selected="emojiGroup === group.key" :title="group.label" :aria-label="group.label"
                        class="rounded-t-lg px-2 pb-1.5 pt-1 text-base transition" :class="emojiGroup === group.key ? 'bg-brand/10' : 'opacity-60 hover:opacity-100'"
                        x-text="group.icon"></button>
            </template>
        </div>
        <div class="grid max-h-44 grid-cols-8 gap-0.5 overflow-y-auto p-2">
            <template x-for="emoji in pickerEmojis()" :key="emojiGroup + emoji">
                <button type="button" @click="insertEmoji(emoji)" :aria-label="'Insert ' + emoji"
                        class="flex h-9 w-full items-center justify-center rounded-lg text-xl transition hover:bg-gray-100 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand"
                        x-text="emoji"></button>
            </template>
        </div>
    </div>

    <div class="flex items-end gap-1.5">
        <button type="button" @click="toggleEmoji()" :aria-expanded="emojiOpen" aria-label="Insert emoji"
                class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-full text-gray-500 transition hover:bg-gray-100 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand sm:h-9 sm:w-9"
                :class="emojiOpen ? 'bg-brand/10 text-brand' : ''">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </button>
        <label class="sr-only" :for="inputId">Message</label>
        <textarea :id="inputId" rows="1" x-model="draft"
                  @keydown="onComposerKeydown"
                  @input="resizeComposer()"
                  :maxlength="maxLength"
                  placeholder="Write a message..."
                  :aria-label="name ? 'Message ' + name : 'Message'"
                  class="max-h-32 min-w-0 flex-1 resize-none rounded-2xl border-0 bg-gray-100 px-3 py-2.5 text-sm leading-5 focus:outline-none focus:ring-2 focus:ring-brand"></textarea>
        {{-- Like button while empty; Send once there is text. --}}
        <button type="button" x-show="!canSend()" @click="toggleLike()" aria-label="Send a thumbs up"
                class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-full text-brand transition hover:bg-brand/10 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand sm:h-9 sm:w-9">
            <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M2 21h2c.55 0 1-.45 1-1v-9c0-.55-.45-1-1-1H2m20-2c0-1.1-.9-2-2-2h-6.31l.95-4.57c.05-.56-.2-1.11-.65-1.46C13.56 3.38 12.76 3 11.83 3c-.62 0-1.21.34-1.57.9L7.5 9H4a2 2 0 00-2 2v9a2 2 0 002 2h16c1.1 0 2-.9 2-2v-2z"></path></svg>
        </button>
        <button type="button" x-show="canSend()" x-cloak @click="send()" aria-label="Send message"
                class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-brand text-white transition hover:opacity-90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand focus-visible:ring-offset-1 sm:h-9 sm:w-9">
            <svg class="h-4 w-4 rotate-90" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
        </button>
    </div>

    <div class="mt-1 flex items-center justify-between gap-2 px-1">
        {{-- Send errors (blocked, too fast, offline). --}}
        <p x-show="notice" x-cloak class="text-[10px] font-medium text-red-600" x-text="notice" role="status"></p>
        <p x-show="!notice" class="hidden text-[10px] text-gray-400 sm:block">Enter to send &middot; Shift+Enter for a new line</p>
        {{-- Counter only near the limit. --}}
        <p x-show="remaining() <= 100" x-cloak class="ml-auto shrink-0 text-[10px] font-semibold" :class="remaining() <= 20 ? 'text-red-600' : 'text-gray-400'" x-text="remaining() + ' left'" aria-live="polite"></p>
    </div>
</div>
