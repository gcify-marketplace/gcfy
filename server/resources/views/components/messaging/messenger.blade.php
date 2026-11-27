{{-- Global Messenger-style dock. ONE instance, mounted once in layouts/main.blade.php. --}}
{{-- The logged-in user's conversations as a buyer (ChatService::buyerDock), keyed "c{conversation id}".
     "Message Seller" buttons dispatch open-chat with { store, product }: the dock asks POST /messages/start
     for the conversation (created on first use) and opens it. Messages save to the database (chat.js). --}}
@php
    $conversations = \App\Services\ChatService::buyerDock(auth()->user());
@endphp

<div id="messenger-root" class="contents"
     x-data="{
         convos: @js((object) $conversations),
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
         startChat(storeId, productId) {
             window.gcfyApi.send('POST', @js(route('messages.start')), { store_id: storeId, product_id: productId || null })
                 .then((data) => {
                     const key = 'c' + data.conversation.id;
                     if (!this.convos[key]) this.convos[key] = data.conversation;
                     this.openChat(key);
                 })
                 .catch((error) => alert(error.status === 401 ? 'Log in to message sellers.' : error.message));
         },
         init() {
             window.addEventListener('open-chat', (e) => {
                 const detail = e.detail || {};
                 const convoKey = detail.conversationId ? 'c' + detail.conversationId : detail.key;
                 if (convoKey && this.convos[convoKey]) {
                     this.openChat(convoKey);
                 } else if (detail.store) {
                     this.startChat(detail.store, detail.product);
                 }
             });

             const params = new URLSearchParams(window.location.search);
             const openChatId = params.get('open_chat');
             if (openChatId) {
                 const key = 'c' + openChatId;
                 if (this.convos[key]) {
                     this.openChat(key);
                 }
                 params.delete('open_chat');
                 const clean = window.location.pathname + (params.toString() ? '?' + params.toString() : '') + window.location.hash;
                 window.history.replaceState(null, '', clean);
             }
         },
     }">

    {{-- Minimized chat bubbles (avatars stacked above the compose position) --}}
    <div class="fixed bottom-24 right-3 sm:right-4 z-[75] flex flex-col-reverse items-end gap-2" aria-label="Minimized chats">
        <template x-for="chat in openChats.filter(c => c.minimized)" :key="chat.id">
            <button type="button" @click="restore(chat.id)"
                    class="relative h-12 w-12 overflow-hidden rounded-full bg-brand text-white shadow-lg flex items-center justify-center text-xs font-bold ring-2 ring-white hover:scale-105 transition-transform focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand"
                    :aria-label="'Restore chat with ' + convos[chat.id].name">
                <span x-text="convos[chat.id].initials"></span>
                <template x-if="convos[chat.id].avatar">
                    <img :src="convos[chat.id].avatar" alt="" class="absolute inset-0 h-full w-full object-cover" onerror="this.remove()">
                </template>
            </button>
        </template>
    </div>

    {{-- Docked windows. Newest chat sits rightmost; earlier chats stack to its left. --}}
    <div class="fixed inset-0 z-[70] sm:inset-auto sm:bottom-4 sm:right-4 flex sm:flex-row-reverse sm:items-end gap-3 pointer-events-none">
        <template x-for="chat in openChats.filter(c => !c.minimized)" :key="chat.id">
            <section
                x-data="{ ...chatBox(), messages: convos[chat.id].messages, conversationId: convos[chat.id].conversationId, name: convos[chat.id].name, avatar: convos[chat.id].initials, avatarUrl: convos[chat.id].avatar || null, inputId: 'chat-draft-' + chat.id, showTimes: false,
                          init() { this.$nextTick(() => { this.scrollThread(); document.getElementById(this.inputId)?.focus(); }); this.pollThread(); this.pollTimer = setInterval(() => this.pollThread(), 5000); if (convos[chat.id].unread) { window.gcfyApi.send('POST', '/messages/' + this.conversationId + '/read').catch(() => {}); convos[chat.id].unread = false; } },
                          destroy() { clearInterval(this.pollTimer); } }"
                class="pointer-events-auto flex flex-col fixed inset-0 sm:static sm:inset-auto sm:w-[328px] sm:h-[455px] bg-white shadow-2xl ring-1 ring-gray-200 sm:rounded-t-xl overflow-hidden transition-opacity duration-150"
                role="dialog"
                :aria-label="'Chat with ' + convos[chat.id].name">
                <x-chat.header>
                    <x-slot name="avatar">
                        <x-ui.avatar-js src="avatarUrl" text="avatar" class="h-8 w-8 bg-brand/10 text-[11px] text-brand" />
                    </x-slot>
                    <x-slot name="title">
                        <div class="relative min-w-0 flex-1" x-data="{ menu: false }" @click.outside="menu = false" @keydown.escape="menu = false">
                            <button type="button" @click="menu = !menu" :aria-expanded="menu" aria-haspopup="menu" class="flex w-full min-w-0 items-center gap-1 rounded-lg px-1 py-1 text-left hover:bg-gray-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand" aria-label="Chat options">
                                <span class="min-w-0">
                                    <span class="block truncate text-xs font-semibold text-gray-900" x-text="convos[chat.id].name"></span>
                                    <span class="block truncate text-[9px] text-gray-400" x-text="convos[chat.id].subtitle"></span>
                                </span>
                                <svg class="h-4 w-4 shrink-0 text-gray-400 transition" :class="menu ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                            </button>
                            <div x-show="menu" x-cloak x-transition.opacity.duration.150ms role="menu" class="absolute left-0 top-full z-30 mt-1 w-48 overflow-hidden rounded-xl border border-gray-200 bg-white py-1 shadow-lg">
                                <a x-show="convos[chat.id].profileUrl" :href="convos[chat.id].profileUrl" role="menuitem" class="block px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">View store</a>
                                <a :href="@js(route('messages.index')) + '?conversation=' + conversationId" role="menuitem" class="block px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">Open in Messages</a>
                            </div>
                        </div>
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
                    <div x-show="messages.length === 0" class="mx-auto w-fit rounded-full bg-gray-100 px-3 py-1 text-[10px] text-gray-400">Say hi and ask about the item.</div>
                    <template x-for="(m, i) in messages" :key="m.id">
                        <x-chat.bubble />
                    </template>
                </div>

                <x-chat.composer />
            </section>
        </template>
    </div>
</div>
