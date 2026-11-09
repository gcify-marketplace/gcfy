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
        $unreadCount = count(array_filter($conversations, fn ($conversation) => $conversation['unread']));
    @endphp

    <div
        x-data="{
            query: '',
            filter: 'all',
            rows: @js($conversations),
            get visibleCount() { return this.rows.filter((row) => this.matches(row)).length; },
            matches(row) {
                const needle = this.query.trim().toLowerCase();
                if (needle && !String(row.name).toLowerCase().includes(needle) && !String(row.preview).toLowerCase().includes(needle)) return false;
                if (this.filter === 'unread') return row.unread === true;
                if (this.filter === 'read') return row.unread !== true;
                return true;
            }
        }"
        class="space-y-6"
    >
        <x-seller.page-header
            title="Messages"
            subtitle="Talk to buyers and answer questions about your listings."
        />

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 sm:gap-6">
            <x-seller.stat-card label="Total Conversations" :value="$totalConversations" />
            <x-seller.stat-card label="Unread Count" :value="$unreadCount" value-tone="danger" />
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
                                <span class="truncate text-sm {{ $conversation['unread'] ? 'font-black text-gray-900' : 'font-semibold text-gray-900' }}">{{ $conversation['name'] }}</span>
                                @if ($conversation['unread'])
                                    <span class="h-2 w-2 shrink-0 rounded-full bg-brand" aria-hidden="true"></span>
                                    <span class="sr-only">Unread</span>
                                @endif
                            </span>
                        </div>
                        <p class="truncate text-sm {{ $conversation['unread'] ? 'font-semibold text-gray-700' : 'text-gray-500' }}">{{ $conversation['preview'] }}</p>
                        <p class="text-xs font-medium text-gray-400 sm:text-right">{{ $conversation['date'] }}</p>
                    </li>
                @endforeach
            </ul>

            <div x-show="visibleCount === 0" x-cloak class="p-5">
                <x-ui.empty-state title="No conversations found" message="Try a different search or filter." icon="search" />
            </div>

            <x-seller.pagination summary="Showing 1–6 of 45 conversations" :pages="[1, 2, 3]" :current="1" />
        </div>
    </div>
</x-seller-layout>
