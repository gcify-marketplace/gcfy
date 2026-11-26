<x-main-layout>
    <div class="max-w-7xl mx-auto px-4 py-8">
        <div class="mb-6">
            <p class="text-xs font-semibold uppercase tracking-wider text-brand">Platform Administration</p>
            <h1 class="text-2xl font-bold text-gray-900">Customer support</h1>
            <p class="text-sm text-gray-500">Messages from the Contact page (support_tickets). Your answer is e-mailed to the sender; members also get a bell.</p>
            <div class="mt-3">@include('admin.partials.nav', ['active' => 'support'])</div>
        </div>

        @if (session('status'))
            <div class="mb-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">{{ session('status') }}</div>
        @endif
        @if ($errors->any())
            <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">{{ $errors->first() }}</div>
        @endif

        <div class="mb-6 grid grid-cols-2 gap-3 sm:grid-cols-4">
            @foreach (['all' => 'All', 'open' => 'Open', 'answered' => 'Answered', 'closed' => 'Closed'] as $key => $label)
                <a href="{{ route('admin.support.index', ['status' => $key]) }}"
                   class="rounded-xl border bg-white p-4 shadow-sm transition hover:border-brand {{ $status === $key ? 'border-brand' : 'border-gray-200' }}">
                    <p class="text-xs text-gray-500">{{ $label }}</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $key === 'all' ? $counts->sum() : ($counts[$key] ?? 0) }}</p>
                </a>
            @endforeach
        </div>

        <div class="space-y-4">
            @forelse ($tickets as $ticket)
                @php($badge = ['open' => 'bg-amber-50 text-amber-700', 'answered' => 'bg-green-50 text-green-700', 'closed' => 'bg-gray-100 text-gray-600'][$ticket->status] ?? 'bg-gray-100 text-gray-700')
                <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm" x-data="{ replying: false }">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div>
                            <p class="text-xs text-gray-400">#{{ $ticket->ticket_id }} · {{ $ticket->created_at?->format('M j, Y g:i A') }} · <span class="capitalize">{{ $ticket->sender_role }}</span></p>
                            <h2 class="text-base font-bold text-gray-900">{{ $ticket->subject }}</h2>
                            <p class="text-sm text-gray-600">{{ $ticket->name }} &lt;{{ $ticket->email }}&gt;{{ $ticket->user ? '' : ' (guest)' }}</p>
                        </div>
                        <span class="rounded-full px-2 py-0.5 text-xs font-semibold capitalize {{ $badge }}">{{ $ticket->status }}</span>
                    </div>
                    <p class="mt-3 whitespace-pre-line text-sm text-gray-700">{{ $ticket->message }}</p>

                    @if ($ticket->status !== 'closed')
                        <div class="mt-4 flex flex-wrap gap-2">
                            <button type="button" @click="replying = !replying" class="rounded-lg bg-brand px-3 py-1.5 text-xs font-semibold text-white hover:opacity-90">{{ $ticket->status === 'answered' ? 'Answer again' : 'Answer' }}</button>
                            <form method="POST" action="{{ route('admin.support.close', $ticket) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="rounded-lg border border-gray-200 px-3 py-1.5 text-xs font-semibold text-gray-600 hover:bg-gray-50">Close</button>
                            </form>
                        </div>
                        <form x-show="replying" x-cloak method="POST" action="{{ route('admin.support.answer', $ticket) }}" class="mt-3 space-y-2">
                            @csrf
                            <label for="reply-{{ $ticket->ticket_id }}" class="text-xs font-semibold text-gray-700">Reply to {{ $ticket->name }}</label>
                            <textarea id="reply-{{ $ticket->ticket_id }}" name="reply" rows="3" maxlength="2000" required class="w-full rounded-lg border-gray-300 text-sm focus:border-brand focus:ring-brand"></textarea>
                            <div class="flex justify-end">
                                <button type="submit" class="rounded-lg bg-brand px-4 py-2 text-xs font-semibold text-white hover:opacity-90">Send answer</button>
                            </div>
                        </form>
                    @endif
                </div>
            @empty
                <div class="rounded-xl border border-gray-200 bg-white px-4 py-8 text-center text-gray-500">No tickets here.</div>
            @endforelse
        </div>

        <div class="mt-4">{{ $tickets->links() }}</div>
    </div>
</x-main-layout>
