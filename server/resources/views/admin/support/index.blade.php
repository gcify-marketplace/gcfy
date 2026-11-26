<x-admin.layout
    active="support"
    title="Customer support"
    subtitle="Messages from the Contact page (support_tickets). Your answer is e-mailed to the sender; members also get a bell."
>
    <div class="grid grid-cols-2 gap-4 sm:grid-cols-4">
        @foreach (['all' => 'All', 'open' => 'Open', 'answered' => 'Answered', 'closed' => 'Closed'] as $key => $label)
            <x-admin.filter-card
                :href="route('admin.support.index', ['status' => $key])"
                :label="$label"
                :value="$key === 'all' ? $counts->sum() : ($counts[$key] ?? 0)"
                :active="$status === $key"
            />
        @endforeach
    </div>

    <div class="space-y-4">
        @forelse ($tickets as $ticket)
            @php($badge = ['open' => 'bg-amber-50 text-amber-700', 'answered' => 'bg-green-50 text-green-700', 'closed' => 'bg-gray-100 text-gray-600'][$ticket->status] ?? 'bg-gray-100 text-gray-700')
            <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm" x-data="{ replying: false }">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div class="min-w-0">
                        <p class="text-xs text-gray-400">#{{ $ticket->ticket_id }} · {{ $ticket->created_at?->format('M j, Y g:i A') }} · <span class="capitalize">{{ $ticket->sender_role }}</span></p>
                        <h2 class="mt-0.5 text-base font-bold text-gray-900">{{ $ticket->subject }}</h2>
                        <p class="text-sm text-gray-600">{{ $ticket->name }} &lt;{{ $ticket->email }}&gt;{{ $ticket->user ? '' : ' (guest)' }}</p>
                    </div>
                    <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold capitalize {{ $badge }}">{{ $ticket->status }}</span>
                </div>

                <p class="mt-3 whitespace-pre-line text-sm text-gray-700">{{ $ticket->message }}</p>

                @if ($ticket->status !== 'closed')
                    <div class="mt-4 flex flex-wrap gap-2">
                        <button type="button" @click="replying = !replying" class="rounded-lg bg-brand px-3 py-1.5 text-xs font-semibold text-white transition hover:opacity-90">{{ $ticket->status === 'answered' ? 'Answer again' : 'Answer' }}</button>
                        <form method="POST" action="{{ route('admin.support.close', $ticket) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="rounded-lg border border-gray-200 px-3 py-1.5 text-xs font-semibold text-gray-600 transition hover:bg-gray-50">Close</button>
                        </form>
                    </div>
                    <form x-show="replying" x-cloak method="POST" action="{{ route('admin.support.answer', $ticket) }}" class="mt-4 space-y-2 border-t border-gray-100 pt-4">
                        @csrf
                        <label for="reply-{{ $ticket->ticket_id }}" class="text-xs font-semibold text-gray-700">Reply to {{ $ticket->name }}</label>
                        <textarea id="reply-{{ $ticket->ticket_id }}" name="reply" rows="3" maxlength="2000" required class="w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-brand focus:ring-brand"></textarea>
                        <div class="flex justify-end">
                            <button type="submit" class="rounded-lg bg-brand px-4 py-2 text-xs font-semibold text-white transition hover:opacity-90">Send answer</button>
                        </div>
                    </form>
                @endif
            </div>
        @empty
            <div class="rounded-2xl border border-gray-200 bg-white px-5 py-12 text-center text-sm text-gray-500 shadow-sm">No tickets here.</div>
        @endforelse
    </div>

    @if ($tickets->hasPages())
        <div class="rounded-2xl border border-gray-200 bg-white px-5 py-3.5 shadow-sm">
            {{ $tickets->links() }}
        </div>
    @endif
</x-admin.layout>
