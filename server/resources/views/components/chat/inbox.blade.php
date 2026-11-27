{{--
    Shared Messenger-style inbox.

    Props:
      - conversations: array of rows (id, name, initials, tone, date, unread, preview, messages[], optional subtitle/subject)
      - showSubject: add the subject line under the name in the list and use it in the thread header (default false)
      - inputId: id for the thread textarea (default chat-thread-input)

    Slots (all optional, rendered inside the Alpine scope so they can bind to it):
      - header: page header
      - stats: stat cards (bind to unreadCount, etc.)
      - filters: search / filter bar (bind to query and filter)
      - footer: pagination or other section footer

    The component owns the Alpine state. Rows come from ChatController@inbox (App\Services\ChatService):
    sending saves to POST /messages/{id}, the open thread checks GET /messages/{id}?after= every 5 seconds,
    and read / unread / block are saved (messages.read_at, user_blocks).
--}}
@props([
    'conversations' => [],
    'showSubject' => false,
    // Unified inbox: tag each row Buying / Selling.
    'showSide' => false,
    'inputId' => 'chat-thread-input',
    'initialConversationId' => null,
    // Unified inbox wording (defaults keep the Seller/Vendor Hub text).
    'blockTitle' => 'Block this buyer?',
    'blockMessage' => 'They will no longer be able to message you, and the conversation leaves your inbox.',
    'emptyHint' => 'Pick a buyer from the list to view the thread.',
])

<div
    x-data="{
        query: '',
        filter: 'all',
        side: 'all', // all | buying | selling (unified /messages tabs; rows carry row.side)
        rows: @js($conversations),
        blocked: [],
        selectedId: null,
        initialConversationId: @js((int) ($initialConversationId ?? request()->query('conversation', 0))),
        showTimes: true,
        showSubject: @js((bool) $showSubject),
        showSide: @js((bool) $showSide),
        inputId: @js($inputId),
        ...chatBox(),
        get visibleRows() { return this.rows.filter((row) => this.matches(row)); },
        get unreadCount() { return this.rows.filter((row) => row.unread && !this.blocked.includes(String(row.id))).length; },
        get messages() { const row = this.selectedRow(); return row ? row.messages : []; },
        get name() { const row = this.selectedRow(); return row ? row.name : ''; },
        get avatar() { const row = this.selectedRow(); return row ? row.initials : ''; },
        get avatarUrl() { const row = this.selectedRow(); return row ? row.avatar : null; },
        get conversationId() { return this.selectedId; },
        init() {
            if (this.initialConversationId) {
                const match = this.rows.find((row) => Number(row.id) === Number(this.initialConversationId));
                if (match) this.select(match);
            }
            this.pollTimer = setInterval(() => { if (this.selectedId) this.pollThread(); }, 5000);
        },
        destroy() { clearInterval(this.pollTimer); },
        selectedRow() { return this.rows.find((row) => row.id === this.selectedId) || null; },
        matches(row) {
            if (this.blocked.includes(String(row.id))) return false;
            if (this.side !== 'all' && row.side !== this.side) return false;
            const needle = this.query.trim().toLowerCase();
            if (needle) {
                const fields = [row.name, row.preview];
                if (this.showSubject) fields.push(row.subject);
                if (!fields.some((field) => String(field || '').toLowerCase().includes(needle))) return false;
            }
            if (this.filter === 'unread') return row.unread === true;
            if (this.filter === 'read') return row.unread !== true;
            return true;
        },
        select(row) {
            this.selectedId = row.id;
            this.notice = '';
            if (row.unread) window.gcfyApi.send('POST', '/messages/' + row.id + '/read').catch(() => {});
            row.unread = false;
            this.$nextTick(() => this.scrollThread());
            this.pollThread();
        },
        backToList() { this.selectedId = null; },
        toggleRead(row) {
            row.unread = !row.unread;
            window.gcfyApi.send('POST', '/messages/' + row.id + (row.unread ? '/unread' : '/read')).catch(() => {});
            this.$dispatch('toast', { message: row.unread ? 'Conversation marked as unread.' : 'Conversation marked as read.' });
        },
        blockBuyer(id) {
            if (id == null) return;
            window.gcfyApi.send('POST', '/messages/' + id + '/block')
                .then((data) => {
                    this.blocked.push(String(id));
                    if (String(this.selectedId) === String(id)) this.selectedId = null;
                    this.$dispatch('toast', { message: data.message });
                })
                .catch((error) => this.$dispatch('toast', { message: error.message }));
        }
    }"
    x-on:open-block-buyer-confirmed.window="blockBuyer($event.detail && $event.detail.id)"
    class="space-y-6"
>
    @isset($header)
        {{ $header }}
    @endisset

    @isset($stats)
        {{ $stats }}
    @endisset

    @isset($filters)
        {{ $filters }}
    @endisset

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
                                    <template x-if="row.avatar">
                                        <img :src="row.avatar" alt="" loading="lazy" class="absolute inset-0 h-full w-full rounded-full object-cover" onerror="this.remove()">
                                    </template>
                                    <span x-show="row.unread" class="absolute -right-0.5 -top-0.5 h-3 w-3 rounded-full border-2 border-white bg-brand" aria-hidden="true"></span>
                                </span>
                                <span class="min-w-0 flex-1">
                                    <span class="flex items-baseline justify-between gap-2">
                                        <span class="flex min-w-0 items-center gap-1.5">
                                            <span class="truncate text-sm" :class="row.unread ? 'font-black text-gray-900' : 'font-semibold text-gray-900'" x-text="row.name"></span>
                                            <template x-if="showSide">
                                                <span class="shrink-0 rounded-full px-1.5 py-0.5 text-[9px] font-bold uppercase tracking-wide" :class="row.side === 'selling' ? 'bg-amber-50 text-amber-700' : 'bg-blue-50 text-blue-700'" x-text="row.side === 'selling' ? 'Selling' : 'Buying'"></span>
                                            </template>
                                        </span>
                                        <span class="shrink-0 text-[10px] text-gray-400" x-text="row.messages.length ? row.messages[row.messages.length - 1].time : row.date"></span>
                                    </span>
                                    <template x-if="showSubject && row.subject">
                                        <span class="mt-0.5 block truncate text-[11px] font-semibold text-gray-700" x-text="row.subject"></span>
                                    </template>
                                    <span class="mt-0.5 block truncate text-xs" :class="row.unread ? 'font-semibold text-gray-600' : 'text-gray-500'" x-text="row.messages.length ? row.messages[row.messages.length - 1].body : row.preview"></span>
                                </span>
                            </button>
                        </li>
                    </template>
                </ul>

                <div x-show="visibleRows.length === 0" x-cloak class="p-5 text-center">
                    <x-ui.empty-state title="No conversations found" message="Try a different search or filter." icon="search" />
                    <button type="button" @click="query = ''; filter = 'all'; side = 'all'" class="mt-4 inline-flex items-center justify-center rounded-xl border border-brand px-4 py-2 text-xs font-bold text-brand transition hover:bg-brand hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand">Clear filters</button>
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
                                <x-ui.avatar-js src="avatarUrl" text="avatar" class="h-8 w-8 bg-brand/10 text-[11px] text-brand" />
                            </x-slot>
                            <x-slot name="title">
                                <template x-if="!showSubject">
                                    <span class="min-w-0 flex-1">
                                        <span class="block truncate text-xs font-semibold text-gray-900" x-text="selectedRow().name"></span>
                                        <span class="block truncate text-[9px] text-gray-400" x-text="selectedRow().subtitle"></span>
                                    </span>
                                </template>
                                <template x-if="showSubject">
                                    <span class="min-w-0 flex-1">
                                        <span class="flex items-baseline justify-between gap-2">
                                            <span class="block truncate text-xs font-semibold text-gray-900" x-text="selectedRow().name"></span>
                                            <span class="shrink-0 text-[9px] text-gray-400" x-text="selectedRow().date"></span>
                                        </span>
                                        <span class="block truncate text-[9px] text-gray-400" x-text="selectedRow().subject"></span>
                                    </span>
                                </template>
                            </x-slot>
                            <x-slot name="actions">
                                <div class="relative" x-data="{ open: false }" @keydown.escape.window="open = false" @click.outside="open = false">
                                    <button type="button" @click="open = !open" :aria-expanded="open" aria-haspopup="menu" aria-label="Conversation actions" class="inline-flex h-8 w-8 items-center justify-center rounded-full text-gray-500 transition hover:bg-gray-100 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand">
                                        <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path d="M10 6a2 2 0 110-4 2 2 0 010 4zm0 6a2 2 0 110-4 2 2 0 010 4zm0 6a2 2 0 110-4 2 2 0 010 4z"/></svg>
                                    </button>
                                    <div x-show="open" x-cloak x-transition.opacity.duration.150ms role="menu" class="absolute right-0 z-20 mt-1 w-44 overflow-hidden rounded-xl border border-gray-200 bg-white py-1 text-left shadow-lg">
                                        <a x-show="selectedRow() && selectedRow().profileUrl" :href="selectedRow() ? selectedRow().profileUrl : '#'" role="menuitem" class="block w-full px-4 py-2 text-left text-sm font-medium text-gray-600 transition hover:bg-gray-50">View profile</a>
                                        <button type="button" role="menuitem" @click="open = false; toggleRead(selectedRow())" class="block w-full px-4 py-2 text-left text-sm font-medium text-gray-600 transition hover:bg-gray-50" x-text="selectedRow() && selectedRow().unread ? 'Mark as read' : 'Mark as unread'"></button>
                                        <button type="button" role="menuitem" @click="open = false; $dispatch('open-block-buyer', { id: selectedId })" class="block w-full px-4 py-2 text-left text-sm font-medium text-red-600 transition hover:bg-red-50">Block</button>
                                    </div>
                                </div>
                            </x-slot>
                        </x-chat.header>

                        <div class="flex-1 min-h-0 space-y-2 overflow-y-auto bg-gray-50/60 px-3 py-3" x-ref="thread" aria-live="polite">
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
                    <p class="text-xs text-gray-500">{{ $emptyHint }}</p>
                </div>
            </div>
        </div>

        @isset($footer)
            {{ $footer }}
        @endisset
    </section>

    <x-ui.confirm-dialog
        event="open-block-buyer"
        :title="$blockTitle"
        :message="$blockMessage"
        confirm-label="Block"
        :danger="true"
    />
</div>
