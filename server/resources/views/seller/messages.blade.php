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

    <x-chat.inbox :conversations="$conversations" input-id="seller-thread-input">
        <x-slot name="header">
            <x-seller.page-header
                title="Messages"
                subtitle="Talk to buyers and answer questions about your listings."
            />
        </x-slot>

        <x-slot name="stats">
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 sm:gap-6">
                <x-seller.stat-card label="Total Conversations" :value="$totalConversations" />
                <x-seller.stat-card label="Unread Count" :value="null" bind="unreadCount" value-tone="danger" />
            </div>
        </x-slot>

        <x-slot name="filters">
            <x-seller.filter-bar>
                <x-seller.search-input model="query" placeholder="Search messages..." aria-label="Search messages" />
                <x-seller.select model="filter" aria-label="Filter by message status">
                    <option value="all">All messages</option>
                    <option value="unread">Unread</option>
                    <option value="read">Read</option>
                </x-seller.select>
            </x-seller.filter-bar>
        </x-slot>

        <x-slot name="footer">
            <x-seller.pagination summary="Showing 1–6 of 45 conversations" :pages="[1, 2, 3]" :current="1" />
        </x-slot>
    </x-chat.inbox>
</x-seller-layout>
