<x-about.layout active="support.contact" eyebrow="DIRECT INQUIRY" title="Contact Us." subtitle="Send us a message and we'll get back to you.">
    @if (session('success'))
        <div class="mb-6 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm font-medium text-green-700">
            {{ session('success') }}
        </div>
    @endif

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
                    value="{{ old('email', auth()->user()?->email) }}"
                    @if (auth()->check()) readonly @endif
                    class="w-full rounded-xl border border-gray-300 px-4 py-2.5 text-base outline-none transition-all duration-200 motion-reduce:transition-none focus:border-brand focus:ring-brand {{ auth()->check() ? 'bg-gray-100 text-gray-600' : '' }}"
                />
                @error('email')
                    <p class="mt-1 text-xs font-semibold text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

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
                    @foreach (config('support.contact_subjects') as $subject)
                        <option value="{{ $subject }}" @selected(old('subject') === $subject)>{{ $subject }}</option>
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
                <button
                    type="button"
                    class="absolute bottom-3 right-3 rounded-lg border border-gray-200 bg-white px-3 py-1.5 text-xs font-bold text-gray-600 transition hover:bg-gray-50"
                >
                    Attach
                </button>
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
        {{-- Your tickets (support_tickets): status set by admins at /admin/support; answers arrive by e-mail. --}}
        <div class="mt-8 rounded-2xl border border-gray-200 bg-white p-6">
            <h3 class="text-sm font-bold text-gray-900">Your support tickets</h3>
            <ul class="mt-3 divide-y divide-gray-100">
                @foreach ($myTickets as $ticket)
                    <li class="flex items-center justify-between gap-4 py-2 text-sm">
                        <span class="text-gray-700">#{{ $ticket->ticket_id }} · {{ $ticket->subject }} <span class="text-xs text-gray-400">{{ $ticket->created_at?->format("M j, Y") }}</span></span>
                        <span class="rounded-full px-2 py-0.5 text-xs font-semibold capitalize {{ ["open" => "bg-amber-50 text-amber-700", "answered" => "bg-green-50 text-green-700", "closed" => "bg-gray-100 text-gray-600"][$ticket->status] ?? "" }}">{{ $ticket->status }}</span>
                    </li>
                @endforeach
            </ul>
        </div>
    @endif
</x-about.layout>
