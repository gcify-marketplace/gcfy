{{-- Global Messenger-style dock. ONE instance, mounted once in layouts/main.blade.php. --}}
{{-- Dummy conversations live in docs/frontend-placeholders.md. No backend; messages do not persist across refresh. --}}
@php
    // Dummy conversations (key = chat key). Names match the vendor dummy data.
    $conversations = [
        'samantha' => [
            'id' => 'samantha',
            'name' => 'Samantha Manalac',
            'subtitle' => 'GC MarketPlace — primary seller',
            'initials' => 'SM',
            'messages' => [
                ['id' => 1, 'from' => 'them', 'body' => 'Hi! Buds 2 Pro still available :)', 'time' => '9:14 AM'],
                ['id' => 2, 'from' => 'me', 'body' => 'Yes po! Is 4PM meet-up at the Annex entrance okay?', 'time' => '9:16 AM'],
                ['id' => 3, 'from' => 'them', 'body' => 'Sure, 4PM works. Bring the cash exactly ₱120 okay?', 'time' => '9:17 AM'],
            ],
        ],
        'mia' => [
            'id' => 'mia',
            'name' => 'Mia Santos',
            'subtitle' => 'Gordon College Bookstore',
            'initials' => 'MS',
            'messages' => [
                ['id' => 1, 'from' => 'me', 'body' => 'Hi Mia! Is the Calculus Early Transcendentals still available?', 'time' => 'Yesterday'],
                ['id' => 2, 'from' => 'them', 'body' => 'Yes po, 8th edition. Slightly used pero sulit pa rin.', 'time' => 'Yesterday'],
                ['id' => 3, 'from' => 'them', 'body' => 'Meet up sabado morning at the Annex entrance?', 'time' => 'Yesterday'],
            ],
        ],
        'daniel' => [
            'id' => 'daniel',
            'name' => 'Daniel Nacionales',
            'subtitle' => 'Seller — Buds 2 Pro',
            'initials' => 'DN',
            'messages' => [
                ['id' => 1, 'from' => 'them', 'body' => 'Hey! Buds are still in stock.', 'time' => 'Mon'],
                ['id' => 2, 'from' => 'me', 'body' => 'Great. Pwede Saturday 10AM at the Oval gate?', 'time' => 'Mon'],
                ['id' => 3, 'from' => 'them', 'body' => 'Sir okay lang yun. See you there!', 'time' => 'Mon'],
            ],
        ],
        'edustore' => [
            'id' => 'edustore',
            'name' => 'EduStore Hub',
            'subtitle' => 'Seller — school supplies',
            'initials' => 'EH',
            'messages' => [
                ['id' => 1, 'from' => 'me', 'body' => 'Hi! Do you take orders in bulk for pencils?', 'time' => 'Tue'],
                ['id' => 2, 'from' => 'them', 'body' => 'Yes po sir! 50 pcs and below, pwede.', 'time' => 'Tue'],
            ],
        ],
    ];
@endphp

<div id="messenger-root" class="contents"
     x-data="{
         convos: @js($conversations),
         openChats: [],
         drafts: {},
         notice: '',
         hidden: true,
         emojis: ['👍', '😂', '❤️', '😮', '😅', '🙏'],

         openChat(id) {
             if (!this.convos[id]) return;
             const existing = this.openChats.find(c => c.id === id);
             if (existing) { existing.minimized = false; this.bump(id); this.$nextTick(() => this.scrollThread(id)); return; }
             const visible = this.openChats.filter(c => !c.minimized);
             if (visible.length >= 3) visible[0].minimized = true;
             this.openChats.push({ id: id, minimized: false });
             this.$nextTick(() => this.scrollThread(id));
         },
         focusChat(id) { this.bump(id); },
         bump(id) {
             const idx = this.openChats.findIndex(c => c.id === id);
             if (idx > -1) { const [c] = this.openChats.splice(idx, 1); this.openChats.push(c); }
         },
         minimize(id) { const c = this.openChats.find(c => c.id === id); if (c) c.minimized = true; },
         restore(id) { const c = this.openChats.find(c => c.id === id); if (c) { c.minimized = false; this.bump(id); this.$nextTick(() => this.scrollThread(id)); } },
         close(id) { this.openChats = this.openChats.filter(c => c.id !== id); delete this.drafts[id]; },
         toggleDraftLike(id) {
             // Like button shows only while the input is empty; it sends a quick reaction.
             this.sendText(id, '👍');
         },
         send(id) {
             const text = (this.drafts[id] || '').trim();
             if (!text) return;
             this.sendText(id, text);
         },
         sendText(id, text) {
             const convo = this.convos[id];
             if (!convo) return;
             const nextId = Math.max(0, ...convo.messages.map(m => m.id)) + 1;
             convo.messages.push({ id: nextId, from: 'me', body: text, time: 'Now' });
             this.drafts[id] = '';
             this.$nextTick(() => this.scrollThread(id));
         },
         insertEmoji(id) {
             // Cycle through a tiny emoji set so the picker button is functional without a backend.
             this.idx = (this.idx ?? -1) + 1;
             this.drafts[id] = (this.drafts[id] || '') + this.emojis[this.idx % this.emojis.length];
         },
         scrollThread(id) {
             const el = document.querySelector('[data-thread=&quot;' + id + '&quot;]');
             if (el) el.scrollTop = el.scrollHeight;
         },
         senderChanged(convo, i) {
             if (i === 0) return true;
             return convo.messages[i - 1].from !== convo.messages[i].from;
         },
         init() {
             window.addEventListener('open-chat', (e) => this.openChat(e.detail?.key));
         },
     }">

    {{-- Minimized chat bubbles (avatars stacked above the compose position) --}}
    <div class="fixed bottom-24 right-3 sm:right-4 z-[75] flex flex-col-reverse items-end gap-2" aria-label="Minimized chats">
        <template x-for="chat in openChats.filter(c => c.minimized)" :key="chat.id">
            <button type="button" @click="restore(chat.id)"
                    class="h-12 w-12 rounded-full bg-brand text-white shadow-lg flex items-center justify-center text-xs font-bold ring-2 ring-white hover:scale-105 transition-transform focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand"
                    :aria-label="'Restore chat with ' + convos[chat.id].name">
                <span x-text="convos[chat.id].initials"></span>
            </button>
        </template>
    </div>

    {{-- Docked windows. Newest chat sits rightmost; earlier chats stack to its left. --}}
    <div class="fixed inset-0 z-[70] sm:inset-auto sm:bottom-4 sm:right-4 flex sm:flex-row-reverse sm:items-end gap-3 pointer-events-none">
        <template x-for="chat in openChats.filter(c => !c.minimized)" :key="chat.id">
            <section
                class="pointer-events-auto flex flex-col fixed inset-0 sm:static sm:inset-auto sm:w-[328px] sm:h-[455px] bg-white shadow-2xl ring-1 ring-gray-200 sm:rounded-t-xl overflow-hidden transition-opacity duration-150"
                role="dialog"
                :aria-label="'Chat with ' + convos[chat.id].name">
                {{-- Header --}}
                <div class="flex h-12 shrink-0 items-center gap-2 border-b border-gray-100 px-2 sm:px-3 bg-white">
                    <span class="h-8 w-8 shrink-0 rounded-full bg-brand/10 text-brand flex items-center justify-center text-[11px] font-bold" x-text="convos[chat.id].initials"></span>
                    <button type="button" @click.prevent class="min-w-0 flex-1 flex items-center gap-1 rounded-lg px-1 py-1 text-left hover:bg-gray-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand" aria-label="Chat options">
                        <span class="min-w-0">
                            <span class="block truncate text-xs font-semibold text-gray-900" x-text="convos[chat.id].name"></span>
                            <span class="block truncate text-[9px] text-gray-400" x-text="convos[chat.id].subtitle"></span>
                        </span>
                        <svg class="w-4 h-4 shrink-0 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <button type="button" class="inline-flex h-11 w-11 sm:h-8 sm:w-8 items-center justify-center rounded-full text-brand hover:bg-brand/10 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand" @click="minimize(chat.id)" aria-label="Minimize chat">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"/></svg>
                    </button>
                    <button type="button" class="inline-flex h-11 w-11 sm:h-8 sm:w-8 items-center justify-center rounded-full text-brand hover:bg-brand/10 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand" @click="close(chat.id)" aria-label="Close chat">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                {{-- Messages --}}
                <div class="flex-1 min-h-0 overflow-y-auto px-3 py-3 space-y-2 bg-white" :data-thread="chat.id" aria-live="polite">
                    <div class="mx-auto w-fit rounded-full bg-gray-100 px-3 py-1 text-[10px] text-gray-400">Dummy conversation — not saved.</div>
                    <template x-for="(m, i) in convos[chat.id].messages" :key="m.id">
                        <div>
                            <template x-if="senderChanged(convos[chat.id], i)">
                                <p class="text-[10px] text-gray-400 mb-1" :class="m.from === 'me' ? 'text-right' : ''" x-text="m.from === 'me' ? 'You' : convos[chat.id].name"></p>
                            </template>
                            <div :class="m.from === 'me' ? 'flex justify-end' : 'flex justify-start items-end gap-2'">
                                <span x-show="m.from !== 'me'" class="h-6 w-6 shrink-0 rounded-full bg-gray-200 flex items-center justify-center text-[9px] font-bold text-gray-500" x-text="convos[chat.id].initials" aria-hidden="true"></span>
                                <div class="max-w-[75%] break-words rounded-2xl px-3 py-2 text-sm"
                                     :class="m.from === 'me' ? 'bg-brand text-white rounded-br-md' : 'bg-gray-100 text-gray-900 rounded-bl-md'"
                                     x-text="m.body"></div>
                            </div>
                        </div>
                    </template>
                </div>

                {{-- Input bar --}}
                <div class="shrink-0 border-t border-gray-100 p-2 bg-white">
                    <div class="flex items-center gap-1.5">
                        <button type="button" class="inline-flex h-11 w-11 sm:h-9 sm:w-9 items-center justify-center rounded-full text-gray-500 hover:bg-gray-100 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand" @click="notice = 'Attachments — demo only.'" aria-label="Attach a file">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        </button>
                        <button type="button" class="inline-flex h-11 w-11 sm:h-9 sm:w-9 items-center justify-center rounded-full text-gray-500 hover:bg-gray-100 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand" @click="notice = 'Image upload — demo only.'" aria-label="Attach an image">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 16M8 8h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        </button>
                        <label class="sr-only" :for="'chat-draft-' + chat.id">Message</label>
                        <textarea :id="'chat-draft-' + chat.id" rows="1" x-model="drafts[chat.id]"
                                  @keydown.enter="if (!$event.shiftKey) { $event.preventDefault(); send(chat.id); }"
                                  placeholder="Aa"
                                  :aria-label="'Message ' + convos[chat.id].name"
                                  class="min-w-0 flex-1 resize-none rounded-2xl bg-gray-100 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand max-h-32"></textarea>
                        <button type="button" class="inline-flex h-11 w-11 sm:h-9 sm:w-9 items-center justify-center rounded-full text-gray-500 hover:bg-gray-100 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand" @click="insertEmoji(chat.id)" aria-label="Insert emoji">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </button>
                        {{-- Like button while empty; Send once there is text. --}}
                        <button type="button" x-show="!(drafts[chat.id] || '').trim()"
                                class="inline-flex h-11 w-11 sm:h-9 sm:w-9 items-center justify-center rounded-full text-brand hover:bg-brand/10 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand" @click="toggleDraftLike(chat.id)" aria-label="Send a thumbs up">
                            <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M2 21h2c.55 0 1-.45 1-1v-9c0-.55-.45-1-1-1H2m20-2c0-1.1-.9-2-2-2h-6.31l.95-4.57c.05-.56-.2-1.11-.65-1.46C13.56 3.38 12.76 3 11.83 3c-.62 0-1.21.34-1.57.9L7.5 9H4a2 2 0 00-2 2v9a2 2 0 002 2h16c1.1 0 2-.9 2-2v-2z"></path></svg>
                        </button>
                        <button type="button" x-show="(drafts[chat.id] || '').trim()" x-cloak
                                class="inline-flex h-11 w-11 sm:h-9 sm:w-9 items-center justify-center rounded-full text-brand hover:bg-brand/10 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand" @click="send(chat.id)" aria-label="Send message">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                        </button>
                    </div>
                    {{-- Demo notice area (attach/image feedback) --}}
                    <p x-show="notice" x-cloak class="mt-1 text-[10px] text-brand font-medium" x-text="notice" role="status"></p>
                </div>
            </section>
        </template>
    </div>
</div>
