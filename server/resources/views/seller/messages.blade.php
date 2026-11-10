<x-seller-layout>
    <x-slot name="title">Messages</x-slot>

    @php
        // DUMMY DATA: remove when controller passes $conversations (each with a 'messages' array).
        $conversations = [
            ['id' => 1, 'name' => 'Maria Santos', 'subtitle' => 'GC Hoodie buyer', 'preview' => 'Thank you! I received the item today.', 'date' => 'Yesterday', 'unread' => false, 'initials' => 'MS', 'tone' => 'bg-blue-50 text-blue-700', 'messages' => [
                ['id' => 1, 'from' => 'them', 'body' => 'Hi! Is the GC Hoodie still available in medium?', 'time' => '9:12 AM'],
                ['id' => 2, 'from' => 'me', 'body' => 'Yes po! Medium size pa.', 'time' => '9:14 AM'],
                ['id' => 3, 'from' => 'them', 'body' => 'Thank you! I received the item today.', 'time' => 'Yesterday'],
            ]],
            ['id' => 2, 'name' => 'Kyle Apan', 'subtitle' => 'Arduino Uno Kit buyer', 'preview' => 'Can we meet at the Annex building tomorrow?', 'date' => 'Oct 24', 'unread' => true, 'initials' => 'KA', 'tone' => 'bg-amber-50 text-amber-700', 'messages' => [
                ['id' => 1, 'from' => 'them', 'body' => 'Hi! Arduino Uno Kit still available?', 'time' => 'Oct 23'],
                ['id' => 2, 'from' => 'me', 'body' => 'Yes, still available po.', 'time' => 'Oct 23'],
                ['id' => 3, 'from' => 'them', 'body' => 'Can we meet at the Annex building tomorrow?', 'time' => 'Oct 24'],
            ]],
            ['id' => 3, 'name' => 'Ana Lopez', 'subtitle' => 'Notebook set buyer', 'preview' => 'Unread message', 'date' => 'Oct 22', 'unread' => true, 'initials' => 'AL', 'tone' => 'bg-rose-50 text-rose-700', 'messages' => [
                ['id' => 1, 'from' => 'them', 'body' => 'Hi, does the notebook set include a pen?', 'time' => 'Oct 22'],
            ]],
            ['id' => 4, 'name' => 'Juan Dela Cruz', 'subtitle' => 'Power bank buyer', 'preview' => 'Is the GC Hoodie still available in medium?', 'date' => 'Oct 21', 'unread' => true, 'initials' => 'JD', 'tone' => 'bg-emerald-50 text-emerald-700', 'messages' => [
                ['id' => 1, 'from' => 'them', 'body' => 'Is the GC Hoodie still available in medium?', 'time' => 'Oct 21'],
                ['id' => 2, 'from' => 'me', 'body' => 'Yes po, meron pa.', 'time' => 'Oct 21'],
            ]],
            ['id' => 5, 'name' => 'Rico Reyes', 'subtitle' => 'Pencil set buyer', 'preview' => 'Sure, I can pick it up after class.', 'date' => 'Oct 20', 'unread' => false, 'initials' => 'RR', 'tone' => 'bg-violet-50 text-violet-700', 'messages' => [
                ['id' => 1, 'from' => 'me', 'body' => 'Sure, I can pick it up after class.', 'time' => 'Oct 20'],
            ]],
            ['id' => 6, 'name' => 'Carlos Villanueva', 'subtitle' => 'Blazer buyer', 'preview' => 'Thanks for the quick reply!', 'date' => 'Oct 19', 'unread' => false, 'initials' => 'CV', 'tone' => 'bg-cyan-50 text-cyan-700', 'messages' => [
                ['id' => 1, 'from' => 'them', 'body' => 'Thanks for the quick reply!', 'time' => 'Oct 19'],
            ]],
        ];
        $totalConversations = 45;
    @endphp

    <div
        x-data="{
            query: '',
            filter: 'all',
            rows: @js($conversations),
            blocked: [],
            selectedId: null,
            showTimes: true,
            inputId: 'seller-thread-input',
            ...chatBox(),
            get visibleRows() { return this.rows.filter((row) => this.matches(row)); },
            get unreadCount() { return this.rows.filter((row) => row.unread && !this.blocked.includes(String(row.id))).length; },
            get messages() { const row = this.selectedRow(); return row ? row.messages : []; },
            get name() { const row = this.selectedRow(); return row ? row.name : ''; },
            get avatar() { const row = this.selectedRow(); return row ? row.initials : ''; },
            selectedRow() { return this.rows.find((row) => row.id === this.selectedId) || null; },
            matches(row) {
                if (this.blocked.includes(String(row.id))) return false;
                const needle = this.query.trim().toLowerCase();
                if (needle && !String(row.name).toLowerCase().includes(needle) && !String(row.preview).toLowerCase().includes(needle)) return false;
                if (this.filter === 'unread') return row.unread === true;
                if (this.filter === 'read') return row.unread !== true;
                return true;
            },
            select(row) {
                this.selectedId = row.id;
                row.unread = false;
                this.$nextTick(() => this.scrollThread());
            },
            backToList() { this.selectedId = null; },
            toggleRead(row) {
                row.unread = !row.unread;
                this.$dispatch('toast', { message: row.unread ? 'Conversation marked as unread.' : 'Conversation marked as read.' });
            },
            blockBuyer(id) {
                if (id == null) return;
                this.blocked.push(String(id));
                if (String(this.selectedId) === String(id)) this.selectedId = null;
                this.$dispatch('toast', { message: 'Buyer blocked (local-only demo).' });
            }
        }"
        x-on:open-block-buyer-confirmed.window="blockBuyer($event.detail && $event.detail.id)"
        class="space-y-6"
    >
        <x-seller.page-header
            title="Messages"
            subtitle="Talk to buyers and answer questions about your listings."
        />

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 sm:gap-6">
            <x-seller.stat-card label="Total Conversations" :value="$totalConversations" />
            <x-seller.stat-card label="Unread Count" :value="null" bind="unreadCount" value-tone="danger" />
        </div>

        <x-seller.filter-bar>
            <x-seller.search-input model="query" placeholder="Search messages..." aria-label="Search messages" />
            <x-seller.select model="filter" aria-label="Filter by message status">
                <option value="all">All messages</option>
                <option value="unread">Unread</option>
                <option value="read">Read</option>
            </x-seller.select>
        </x-seller.filter-bar>

        <section class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
            <div class="grid lg:grid-cols-[minmax(0,20rem)_minmax(0,1fr)]">
                {{-- Conversation list --}}
                <div class="border-b border-gray-100 lg:border-b-0 lg:border-r" :class="selectedId ? 'hidden lg:block' : 'block'">
                    <ul class="divide-y divide-gray-100 lg:h-[32rem] lg:overflow-y-auto">
                        <template x-for="row in visibleRows" :key="row.id">
                            <li>
                                <button
                                    type="button"
                                    @click="select(row)"
                                    class="flex w-full items-center gap-3 px-4 py-3 text-left transition hover:bg-gray-50"
                                    :class="selectedId === row.id ? 'bg-brand/5' : ''"
                                >
                                    <span class="relative flex h-11 w-11 shrink-0 items-center justify-center rounded-full text-xs font-black" :class="row.tone">
                                        <span x-text="row.initials"></span>
                                        <span x-show="row.unread" class="absolute -right-0.5 -top-0.5 h-3 w-3 rounded-full border-2 border-white bg-brand" aria-hidden="true"></span>
                                    </span>
                                    <span class="min-w-0 flex-1">
                                        <span class="flex items-baseline justify-between gap-2">
                                            <span class="truncate text-sm" :class="row.unread ? 'font-black text-gray-900' : 'font-semibold text-gray-900'" x-text="row.name"></span>
                                            <span class="shrink-0 text-[10px] text-gray-400" x-text="row.messages.length ? row.messages[row.messages.length - 1].time : row.date"></span>
                                        </span>
                                        <span class="mt-0.5 block truncate text-xs" :class="row.unread ? 'font-semibold text-gray-600' : 'text-gray-500'" x-text="row.messages.length ? row.messages[row.messages.length - 1].body : row.preview"></span>
                                    </span>
                                </button>
                            </li>
                        </template>
                    </ul>

                    <div x-show="visibleRows.length === 0" x-cloak class="p-5 text-center">
                        <x-ui.empty-state title="No conversations found" message="Try a different search or filter." icon="search" />
                        <button type="button" @click="query = ''; filter = 'all'" class="mt-4 inline-flex items-center justify-center rounded-xl border border-brand px-4 py-2 text-xs font-bold text-brand transition hover:bg-brand hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand">Clear filters</button>
                    </div>
                </div>

                {{-- Thread --}}
                <div class="flex-col" :class="selectedRow() ? 'flex' : 'hidden lg:flex'">
                    <template x-if="selectedRow()">
                        <div class="flex h-[70vh] flex-col lg:h-[32rem]">
                            <x-chat.header>
                                <x-slot name="back">
                                    <button type="button" @click="backToList()" aria-label="Back to conversations" class="inline-flex h-8 w-8 items-center justify-center rounded-full text-gray-500 transition hover:bg-gray-100 lg:hidden">
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                                    </button>
                                </x-slot>
                                <x-slot name="avatar">
                                    <span class="h-8 w-8 shrink-0 rounded-full bg-brand/10 text-brand flex items-center justify-center text-[11px] font-bold" aria-hidden="true" x-text="avatar"></span>
                                </x-slot>
                                <x-slot name="title">
                                    <span class="min-w-0 flex-1">
                                        <span class="block truncate text-xs font-semibold text-gray-900" x-text="selectedRow().name"></span>
                                        <span class="block truncate text-[9px] text-gray-400" x-text="selectedRow().subtitle"></span>
                                    </span>
                                </x-slot>
                                <x-slot name="actions">
                                    <div class="relative" x-data="{ open: false }" @keydown.escape.window="open = false" @click.outside="open = false">
                                        <button type="button" @click="open = !open" :aria-expanded="open" aria-haspopup="menu" aria-label="Conversation actions" class="inline-flex h-8 w-8 items-center justify-center rounded-full text-gray-500 transition hover:bg-gray-100 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand">
                                            <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path d="M10 6a2 2 0 110-4 2 2 0 010 4zm0 6a2 2 0 110-4 2 2 0 010 4zm0 6a2 2 0 110-4 2 2 0 010 4z"/></svg>
                                        </button>
                                        <div x-show="open" x-cloak x-transition.opacity.duration.150ms role="menu" class="absolute right-0 z-20 mt-1 w-44 overflow-hidden rounded-xl border border-gray-200 bg-white py-1 text-left shadow-lg">
                                            <button type="button" role="menuitem" @click="open = false; toggleRead(selectedRow())" class="block w-full px-4 py-2 text-left text-sm font-medium text-gray-600 transition hover:bg-gray-50" x-text="selectedRow() && selectedRow().unread ? 'Mark as read' : 'Mark as unread'"></button>
                                            <button type="button" role="menuitem" @click="open = false; $dispatch('open-block-buyer', { id: selectedId })" class="block w-full px-4 py-2 text-left text-sm font-medium text-red-600 transition hover:bg-red-50">Block</button>
                                        </div>
                                    </div>
                                </x-slot>
                            </x-chat.header>

                            {{-- TODO(backend): persist messages; sending is local-only for the scaffold. --}}
                            <div class="flex-1 min-h-0 space-y-2 overflow-y-auto bg-gray-50/60 px-3 py-3" x-ref="thread" aria-live="polite">
                                <div class="mx-auto w-fit rounded-full bg-gray-100 px-3 py-1 text-[10px] text-gray-400">Dummy conversation — not saved.</div>
                                <template x-for="(m, i) in messages" :key="m.id">
                                    <x-chat.bubble />
                                </template>
                            </div>

                            <x-chat.composer />
                        </div>
                    </template>

                    <div x-show="!selectedRow()" class="hidden h-[32rem] flex-1 flex-col items-center justify-center gap-2 p-10 text-center lg:flex">
                        <div class="flex h-12 w-12 items-center justify-center rounded-full bg-brand/10 text-brand">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                        </div>
                        <p class="text-sm font-semibold text-gray-900">Select a conversation to start messaging</p>
                        <p class="text-xs text-gray-500">Pick a buyer from the list to view the thread.</p>
                    </div>
                </div>
            </div>

            <x-seller.pagination summary="Showing 1–6 of 45 conversations" :pages="[1, 2, 3]" :current="1" />
        </section>

        <x-ui.confirm-dialog
            event="open-block-buyer"
            title="Block this buyer?"
            message="They will no longer be able to message you. This action is not persisted yet."
            confirm-label="Block"
            :danger="true"
        />
    </div>
</x-seller-layout>
