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
         hidden: true,

         openChat(id) {
             if (!this.convos[id]) return;
             const existing = this.openChats.find(c => c.id === id);
             if (existing) { existing.minimized = false; this.bump(id); return; }
             const visible = this.openChats.filter(c => !c.minimized);
             if (visible.length >= 3) visible[0].minimized = true;
             this.openChats.push({ id: id, minimized: false });
         },
         focusChat(id) { this.bump(id); },
         bump(id) {
             const idx = this.openChats.findIndex(c => c.id === id);
             if (idx > -1) { const [c] = this.openChats.splice(idx, 1); this.openChats.push(c); }
         },
         minimize(id) { const c = this.openChats.find(c => c.id === id); if (c) c.minimized = true; },
         restore(id) { const c = this.openChats.find(c => c.id === id); if (c) { c.minimized = false; this.bump(id); } },
         close(id) { this.openChats = this.openChats.filter(c => c.id !== id); },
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
                x-data="{ ...chatBox(), messages: convos[chat.id].messages, name: convos[chat.id].name, avatar: convos[chat.id].initials, inputId: 'chat-draft-' + chat.id, showTimes: false, init() { this.$nextTick(() => this.scrollThread()); } }"
                class="pointer-events-auto flex flex-col fixed inset-0 sm:static sm:inset-auto sm:w-[328px] sm:h-[455px] bg-white shadow-2xl ring-1 ring-gray-200 sm:rounded-t-xl overflow-hidden transition-opacity duration-150"
                role="dialog"
                :aria-label="'Chat with ' + convos[chat.id].name">
                <x-chat.header>
                    <x-slot name="avatar">
                        <span class="h-8 w-8 shrink-0 rounded-full bg-brand/10 text-brand flex items-center justify-center text-[11px] font-bold" aria-hidden="true" x-text="avatar"></span>
                    </x-slot>
                    <x-slot name="title">
                        <button type="button" @click.prevent class="min-w-0 flex-1 flex items-center gap-1 rounded-lg px-1 py-1 text-left hover:bg-gray-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand" aria-label="Chat options">
                            <span class="min-w-0">
                                <span class="block truncate text-xs font-semibold text-gray-900" x-text="convos[chat.id].name"></span>
                                <span class="block truncate text-[9px] text-gray-400" x-text="convos[chat.id].subtitle"></span>
                            </span>
                            <svg class="w-4 h-4 shrink-0 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                    </x-slot>
                    <x-slot name="actions">
                        <button type="button" class="inline-flex h-11 w-11 sm:h-8 sm:w-8 items-center justify-center rounded-full text-brand hover:bg-brand/10 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand" @click="minimize(chat.id)" aria-label="Minimize chat">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"/></svg>
                        </button>
                        <button type="button" class="inline-flex h-11 w-11 sm:h-8 sm:w-8 items-center justify-center rounded-full text-brand hover:bg-brand/10 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand" @click="close(chat.id)" aria-label="Close chat">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </x-slot>
                </x-chat.header>

                {{-- Messages --}}
                <div class="flex-1 min-h-0 overflow-y-auto px-3 py-3 space-y-2 bg-white" :data-thread="chat.id" x-ref="thread" aria-live="polite">
                    <div class="mx-auto w-fit rounded-full bg-gray-100 px-3 py-1 text-[10px] text-gray-400">Dummy conversation — not saved.</div>
                    <template x-for="(m, i) in messages" :key="m.id">
                        <x-chat.bubble />
                    </template>
                </div>

                <x-chat.composer />
            </section>
        </template>
    </div>
</div>
