<x-about.layout active="support.contact" eyebrow="DIRECT INQUIRY" title="Contact Us." subtitle="Send us a message and we'll get back to you.">
    @if (session('success'))
        <div class="mb-6 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm font-medium text-green-700">
            {{ session('success') }}
        </div>
    @endif

    @guest
        <div class="mb-6 rounded-xl border border-brand/20 bg-brand-light/40 px-4 py-3 text-sm text-gray-700">
            <span class="font-semibold text-gray-900">Suspended or unable to sign in?</span>
            You can still submit a support ticket or suspension appeal while logged out — our admin team will send their reply to the email address you provide below.
        </div>
    @endguest

    <form method="POST" action="{{ route('support.contact.send') }}" x-data="reveal" :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-8'" class="space-y-6 transition-all duration-700 ease-out motion-reduce:transition-none motion-reduce:transform-none">
        @csrf

        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
            <div>
                <label for="name" class="mb-1 block text-sm font-bold text-gray-900">Full Name <span class="text-red-500" aria-hidden="true">*</span></label>
                <input
                    id="name"
                    name="name"
                    type="text"
                    value="{{ old('name', auth()->user()?->name) }}"
                    @if (auth()->check()) readonly @endif
                    class="w-full rounded-xl border border-gray-300 px-4 py-2.5 text-base outline-none transition-all duration-200 motion-reduce:transition-none focus:border-brand focus:ring-brand {{ auth()->check() ? 'bg-gray-100 text-gray-600' : '' }}"
                />
                @error('name')
                    <p class="mt-1 text-xs font-semibold text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="email" class="mb-1 block text-sm font-bold text-gray-900">Domain Email <span class="text-red-500" aria-hidden="true">*</span></label>
                <input
                    id="email"
                    name="email"
                    type="email"
                    value="{{ old('email', auth()->user()?->email ?? request()->query('email')) }}"
                    @if (auth()->check()) readonly @endif
                    class="w-full rounded-xl border border-gray-300 px-4 py-2.5 text-base outline-none transition-all duration-200 motion-reduce:transition-none focus:border-brand focus:ring-brand {{ auth()->check() ? 'bg-gray-100 text-gray-600' : '' }}"
                />
                @error('email')
                    <p class="mt-1 text-xs font-semibold text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        @php
            $selectedSubject = (string) old('subject', request()->query('subject', ''));
            $contactSubjects = config('support.contact_subjects');
        @endphp

        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
            <div>
                <label for="role" class="mb-1 block text-sm font-bold text-gray-900">Role</label>
                <x-ui.select id="role" name="role" placeholder="Select a role" :error="$errors->has('role')">
                    @foreach (config('support.contact_roles') as $role)
                        <option value="{{ $role }}" @selected(old('role') === $role)>{{ $role }}</option>
                    @endforeach
                </x-ui.select>
                @error('role')
                    <p class="mt-1 text-xs font-semibold text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="subject" class="mb-1 block text-sm font-bold text-gray-900">Subject <span class="text-red-500" aria-hidden="true">*</span></label>
                <x-ui.select id="subject" name="subject" placeholder="Select a subject" :error="$errors->has('subject')">
                    @if ($selectedSubject !== '' && ! in_array($selectedSubject, $contactSubjects, true))
                        <option value="{{ $selectedSubject }}" selected>{{ $selectedSubject }}</option>
                    @endif
                    @foreach ($contactSubjects as $subject)
                        <option value="{{ $subject }}" @selected($selectedSubject === $subject)>{{ $subject }}</option>
                    @endforeach
                </x-ui.select>
                @error('subject')
                    <p class="mt-1 text-xs font-semibold text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div>
            <label for="message" class="mb-1 block text-sm font-bold text-gray-900">Message <span class="text-red-500" aria-hidden="true">*</span></label>
            <div class="relative">
                <textarea
                    id="message"
                    name="message"
                    rows="5"
                    class="w-full rounded-xl border border-gray-300 px-4 py-2.5 text-base outline-none transition-all duration-200 motion-reduce:transition-none focus:border-brand focus:ring-brand"
                    placeholder="Tell us how we can help..."
                >{{ old('message') }}</textarea>
            </div>
            @error('message')
                <p class="mt-1 text-xs font-semibold text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <button type="submit" class="inline-flex items-center justify-center rounded-xl bg-blue-600 px-6 py-3 text-sm font-bold text-white shadow-sm transition-all duration-200 motion-reduce:transition-none motion-reduce:transform-none hover:bg-blue-700 active:scale-95 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2">
                Send Message
            </button>
        </div>
    </form>

    <div x-data="reveal" :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-8'" class="mt-8 rounded-2xl bg-gray-100 p-6 transition-all duration-700 ease-out motion-reduce:transition-none motion-reduce:transform-none">
        <h3 class="text-sm font-bold text-gray-900">Response Time Expectation</h3>
        <p class="mt-2 text-sm text-gray-600">Our team is available Monday to Friday, 8:00 AM - 5:00 PM. Messages are answered within 24 business hours.</p>
    </div>
    @if (isset($myTickets) && $myTickets->isNotEmpty())
        {{-- Your tickets (support_tickets): click any ticket to read your message and the full support reply in-app. --}}
        <div id="my-tickets"
             x-data="{ openTicket: @js((int) request('ticket', 0)) }"
             class="mt-8 rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
            <div class="flex items-center justify-between gap-2">
                <h3 class="text-sm font-bold text-gray-900">Your support tickets</h3>
                <span class="text-xs text-gray-400">Click a ticket to view details &amp; reply</span>
            </div>
            <ul class="mt-3 divide-y divide-gray-100">
                @foreach ($myTickets as $ticket)
                    @php
                        $badge = [
                            'open' => 'bg-amber-50 text-amber-700',
                            'answered' => 'bg-green-50 text-green-700',
                            'closed' => 'bg-gray-100 text-gray-600',
                        ][$ticket->status] ?? 'bg-gray-100 text-gray-600';
                    @endphp
                    <li id="ticket-{{ $ticket->ticket_id }}"
                        class="py-3 transition-colors"
                        :class="openTicket === {{ $ticket->ticket_id }} ? 'rounded-xl bg-brand-50/40 px-3 -mx-3 ring-1 ring-brand/20' : ''">
                        <button type="button"
                                @click="openTicket = openTicket === {{ $ticket->ticket_id }} ? 0 : {{ $ticket->ticket_id }}"
                                :aria-expanded="openTicket === {{ $ticket->ticket_id }}"
                                class="flex w-full items-center justify-between gap-4 text-left text-sm">
                            <span class="min-w-0 font-medium text-gray-800">
                                <span class="font-mono text-xs font-semibold text-gray-500">#{{ $ticket->ticket_id }}</span>
                                · {{ $ticket->subject }}
                                <span class="ml-1 text-xs font-normal text-gray-400">{{ $ticket->created_at?->format('M j, Y') }}</span>
                            </span>
                            <span class="flex shrink-0 items-center gap-2">
                                <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold capitalize {{ $badge }}">{{ $ticket->status }}</span>
                                <svg class="h-4 w-4 text-gray-400 transition-transform duration-150" :class="openTicket === {{ $ticket->ticket_id }} ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </span>
                        </button>

                        <div x-show="openTicket === {{ $ticket->ticket_id }}" x-cloak class="mt-3 space-y-3 border-t border-gray-100 pt-3 text-sm">
                            <div>
                                <p class="text-[11px] font-bold uppercase tracking-wider text-gray-400">Your message</p>
                                <p class="mt-1 whitespace-pre-line text-gray-700">{{ $ticket->message }}</p>
                            </div>

                            @if ($ticket->admin_reply)
                                <div class="rounded-xl border border-brand/20 bg-white p-4">
                                    <div class="flex items-center justify-between gap-2">
                                        <p class="text-[11px] font-bold uppercase tracking-wider text-brand">GC Marketplace Support Reply</p>
                                        @if ($ticket->replied_at)
                                            <span class="text-xs text-gray-400">{{ $ticket->replied_at->format('M j, Y g:i A') }}</span>
                                        @endif
                                    </div>
                                    <p class="mt-1.5 whitespace-pre-line text-gray-800">{{ $ticket->admin_reply }}</p>
                                </div>
                            @else
                                <p class="text-xs italic text-gray-500">Waiting for a reply from GC Marketplace Support.</p>
                            @endif
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>
    @endif
</x-about.layout>
