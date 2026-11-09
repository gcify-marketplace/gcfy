<x-seller-layout>
    <x-slot name="title">Messages</x-slot>

    @php
        // DUMMY DATA: remove when controller passes $conversations.
        $conversations = [
            ['id' => 1, 'name' => 'Maria Santos', 'preview' => 'Thank you! I received the item today.', 'date' => 'Yesterday', 'unread' => false, 'initials' => 'MS', 'tone' => 'bg-blue-50 text-blue-700'],
            ['id' => 2, 'name' => 'Kyle Apan', 'preview' => 'Can we meet at the Annex building tomorrow?', 'date' => 'Oct 24', 'unread' => false, 'initials' => 'KA', 'tone' => 'bg-amber-50 text-amber-700'],
            ['id' => 3, 'name' => 'Ana Lopez', 'preview' => 'Unread message', 'date' => 'Oct 22', 'unread' => true, 'initials' => 'AL', 'tone' => 'bg-rose-50 text-rose-700'],
            ['id' => 4, 'name' => 'Juan Dela Cruz', 'preview' => 'Is the GC Hoodie still available in medium?', 'date' => 'Oct 21', 'unread' => true, 'initials' => 'JD', 'tone' => 'bg-emerald-50 text-emerald-700'],
            ['id' => 5, 'name' => 'Rico Reyes', 'preview' => 'Sure, I can pick it up after class.', 'date' => 'Oct 20', 'unread' => false, 'initials' => 'RR', 'tone' => 'bg-violet-50 text-violet-700'],
            ['id' => 6, 'name' => 'Carlos Villanueva', 'preview' => 'Thanks for the quick reply!', 'date' => 'Oct 19', 'unread' => true, 'initials' => 'CV', 'tone' => 'bg-cyan-50 text-cyan-700'],
        ];
        $totalConversations = 45;
    @endphp

    <div
        x-data="{
            query: '',
            filter: 'all',
            rows: @js($conversations),
            blocked: [],
            get visibleCount() { return this.rows.filter((row) => this.matches(row)).length; },
            get unreadCount() { return this.rows.filter((row) => row.unread && !this.blocked.includes(String(row.id))).length; },
            matches(row) {
                if (this.blocked.includes(String(row.id))) return false;
                const needle = this.query.trim().toLowerCase();
                if (needle && !String(row.name).toLowerCase().includes(needle) && !String(row.preview).toLowerCase().includes(needle)) return false;
                if (this.filter === 'unread') return row.unread === true;
                if (this.filter === 'read') return row.unread !== true;
                return true;
            },
            markRead(index) {
                const row = this.rows[index];
                if (row) row.unread = false;
                this.$dispatch('toast', { message: 'Conversation marked as read.' });
            },
            blockBuyer(id) {
                if (id == null) return;
                this.blocked.push(String(id));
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

        {{-- Beginner note: rows stay server-rendered; Alpine only hides the ones that do not match the search and filter. --}}
        <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
            <ul class="divide-y divide-gray-100">
                @foreach ($conversations as $conversation)
                    <li
                        x-show="matches(rows[{{ $loop->index }}])"
                        class="grid gap-2 px-5 py-5 transition hover:bg-gray-50 sm:grid-cols-[minmax(0,15rem)_minmax(0,1fr)_auto] sm:items-center sm:gap-6"
                    >
                        <div class="flex min-w-0 items-center gap-3">
                            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full text-xs font-black {{ $conversation['tone'] }}">{{ $conversation['initials'] }}</span>
                            <span class="flex min-w-0 items-center gap-2">
                                <span class="truncate text-sm" :class="rows[{{ $loop->index }}].unread ? 'font-black text-gray-900' : 'font-semibold text-gray-900'">{{ $conversation['name'] }}</span>
                                <span x-show="rows[{{ $loop->index }}].unread" class="h-2 w-2 shrink-0 rounded-full bg-brand" aria-hidden="true"></span>
                                <span x-show="rows[{{ $loop->index }}].unread" class="sr-only">Unread</span>
                            </span>
                        </div>
                        <p class="truncate text-sm" :class="rows[{{ $loop->index }}].unread ? 'font-semibold text-gray-700' : 'text-gray-500'">{{ $conversation['preview'] }}</p>
                        <div class="flex flex-col items-start gap-2 sm:items-end">
                            <p class="text-xs font-medium text-gray-400">{{ $conversation['date'] }}</p>
                            <div class="flex flex-wrap items-center gap-x-3 gap-y-1.5">
                                <button
                                    type="button"
                                    @click="$dispatch('open-reply', { id: {{ $conversation['id'] }}, name: @js($conversation['name']) })"
                                    aria-label="Reply to {{ $conversation['name'] }}"
                                    class="text-xs font-bold text-brand transition hover:underline"
                                >
                                    Reply
                                </button>
                                <button
                                    type="button"
                                    x-show="rows[{{ $loop->index }}].unread"
                                    @click="markRead({{ $loop->index }})"
                                    aria-label="Mark conversation with {{ $conversation['name'] }} as read"
                                    class="text-xs font-bold text-gray-600 transition hover:text-brand"
                                >
                                    Mark as read
                                </button>
                                <button
                                    type="button"
                                    @click="$dispatch('open-block-buyer', { id: {{ $conversation['id'] }} })"
                                    aria-label="Block {{ $conversation['name'] }}"
                                    class="text-xs font-bold text-red-600 transition hover:text-red-700"
                                >
                                    Block
                                </button>
                            </div>
                        </div>
                    </li>
                @endforeach
            </ul>

            <div x-show="visibleCount === 0" x-cloak class="p-5 text-center">
                <x-ui.empty-state title="No conversations found" message="Try a different search or filter." icon="search" />
                <button type="button" @click="query = ''; filter = 'all'" class="mt-4 inline-flex items-center justify-center rounded-xl border border-brand px-4 py-2 text-xs font-bold text-brand transition hover:bg-brand hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand">Clear filters</button>
            </div>

            <x-seller.pagination summary="Showing 1–6 of 45 conversations" :pages="[1, 2, 3]" :current="1" />
        </div>

        <x-ui.confirm-dialog
            event="open-block-buyer"
            title="Block this buyer?"
            message="They will no longer be able to message you. This action is not persisted yet."
            confirm-label="Block"
            :danger="true"
        />

        {{-- Reply to a buyer. --}}
        <div
            x-data="{
                isOpen: false,
                buyerName: '',
                message: '',
                open(event) {
                    this.buyerName = event && event.detail ? (event.detail.name || '') : '';
                    this.message = '';
                    this.isOpen = true;
                    document.body.style.overflow = 'hidden';
                    this.$nextTick(() => this.$root.querySelector('[data-modal-panel]')?.focus());
                },
                requestClose() {
                    this.isOpen = false;
                    document.body.style.overflow = '';
                },
                send() {
                    // TODO(backend): POST the message to the conversations endpoint; local-only for the scaffold.
                    this.requestClose();
                    this.$dispatch('toast', { message: 'Reply sent (local-only demo).' });
                },
                trapFocus(e) {
                    if (!this.isOpen) return;
                    const scope = this.$root.querySelector('[data-modal-panel]');
                    if (!scope) return;
                    const nodes = Array.from(scope.querySelectorAll('a[href],button:not([disabled]),input:not([disabled]),select:not([disabled]),textarea:not([disabled]),[tabindex]:not([tabindex=\'-1\'])')).filter((n) => n.offsetParent !== null);
                    if (!nodes.length) return;
                    const first = nodes[0];
                    const last = nodes[nodes.length - 1];
                    if (e.shiftKey && (document.activeElement === first || document.activeElement === scope)) {
                        e.preventDefault();
                        last.focus();
                    } else if (!e.shiftKey && document.activeElement === last) {
                        e.preventDefault();
                        first.focus();
                    }
                }
            }"
            x-on:open-reply.window="open($event)"
            class="contents"
        >
            <x-ui.modal max-width="max-w-xl" :sheet="false" labelledby="message-reply-title">
                <div class="flex items-center justify-between border-b border-gray-100 px-6 py-4">
                    <h2 id="message-reply-title" class="text-lg font-bold text-gray-900">Reply to <span x-text="buyerName || 'buyer'"></span></h2>
                    <button type="button" @click="requestClose()" aria-label="Close reply form" class="rounded-lg p-2 text-gray-400 transition hover:bg-gray-100 hover:text-gray-600">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <div class="p-6">
                    <label for="message-reply-text" class="mb-1 block text-sm font-bold text-gray-900">Your reply</label>
                    <textarea id="message-reply-text" rows="4" x-model="message" placeholder="Answer the buyer's question." class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm outline-none transition focus:border-brand focus:ring-brand"></textarea>
                </div>
                <div class="flex flex-col-reverse gap-3 border-t border-gray-100 px-6 py-4 sm:flex-row sm:justify-end">
                    <x-ui.button variant="outline" class="w-full sm:w-auto" @click="requestClose()">Cancel</x-ui.button>
                    <button type="button" @click="send()" :disabled="!message.trim()" class="inline-flex w-full items-center justify-center rounded-md bg-brand px-4 py-2 text-sm font-medium text-white transition hover:opacity-90 focus:outline-none focus:ring-2 focus:ring-brand focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50 sm:w-auto">Send reply</button>
                </div>
            </x-ui.modal>
        </div>
    </div>
</x-seller-layout>
