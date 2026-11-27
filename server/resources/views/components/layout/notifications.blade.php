{{--
    Navbar notifications bell + dropdown (logged-in users only).

    The logged-in user's inbox (table notifications, NotificationService::inbox).
    Text-only items; each row is a direct link to the related page. Read / read-all /
    dismiss are saved by NotificationController, which only lets the owner change a row.

    Events:
      - window "mini-cart-opened" -> close this panel (panels never overlap)
    Dismissal: toggle button, click outside, Escape, or the close button.
--}}
@props(['items' => null, 'tone' => 'dark'])

@php
    $notificationItems = collect($items ?? (auth()->check() ? \App\Services\NotificationService::inbox(auth()->user()) : []));
    $notificationsPayload = $notificationItems->values()->all();
    $notificationUrls = [
        'read' => url('/notifications/__ID__/read'),
        'readAll' => route('notifications.read-all'),
        'destroy' => url('/notifications/__ID__'),
        'csrf' => csrf_token(),
    ];
@endphp

<div
    x-data="notificationsDropdown(@js($notificationsPayload), @js($notificationUrls))"
    x-on:mini-cart-opened.window="open && close()"
    x-on:navbar-dropdown-opened.window="open && $event.detail !== $el && close()"
    class="relative"
>
    <button
        x-ref="bellBtn"
        type="button"
        :aria-label="unreadCount > 0 ? unreadCount + ' unread notifications' : 'Notifications'"
        aria-controls="notification-panel"
        :aria-expanded="open"
        @click="toggle()"
        class="relative flex h-11 w-11 items-center justify-center rounded-full transition-colors focus-visible:outline-none focus-visible:ring-2 {{ $tone === 'light' ? 'text-gray-500 hover:bg-gray-100 hover:text-gray-700 focus-visible:ring-brand' : 'hover:bg-white/10 focus-visible:ring-white' }}"
    >
        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
        </svg>
        <x-ui.badge x-show="unreadCount > 0" x-cloak x-text="badgeLabel" label="1" />
    </button>

    <div
        id="notification-panel"
        role="dialog"
        aria-labelledby="notification-title"
        x-show="open"
        x-cloak
        x-transition:enter="transition ease-out duration-200 motion-reduce:transition-none"
        x-transition:enter-start="opacity-0 -translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150 motion-reduce:transition-none"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-2"
        @click.outside="!$refs.bellBtn.contains($event.target) && close()"
        @keydown.escape.window="close()"
        class="fixed inset-x-3 z-[60] mx-auto w-auto max-w-sm rounded-2xl border border-gray-200 bg-white text-gray-700 shadow-2xl sm:absolute sm:inset-x-auto sm:right-0 sm:mt-2 sm:w-96 sm:max-w-none {{ $tone === 'light' ? 'top-16' : 'top-14' }}"
    >
        <div class="flex max-h-[min(70dvh,28rem)] flex-col overflow-hidden">

            {{-- Header --}}
            <div class="flex items-center justify-between gap-3 border-b border-gray-100 px-3 py-2.5">
                <div class="flex items-center gap-2">
                    <h2 id="notification-title" class="text-sm font-bold text-gray-900">Notifications</h2>
                    <span x-show="unreadCount > 0" x-cloak class="text-xs font-medium text-gray-500" x-text="unreadCount + ' unread'"></span>
                </div>
                <button
                    x-ref="closeBtn"
                    type="button"
                    @click="close()"
                    aria-label="Close notifications"
                    class="rounded-full p-1.5 text-gray-400 transition-colors hover:bg-gray-100 hover:text-gray-600 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand"
                >
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <div class="flex-1 overflow-y-auto">
                {{-- Mark all read --}}
                <div class="flex justify-end border-b border-gray-100 px-3 py-2" x-show="unreadCount > 0" x-cloak>
                    <button type="button" @click="markAllRead()" class="text-[11px] font-semibold text-brand hover:opacity-80 transition-opacity">
                        Mark all as read
                    </button>
                </div>

                {{-- Empty state --}}
                <template x-if="items.length === 0">
                    <div class="flex flex-col items-center justify-center gap-2 px-6 py-12 text-center">
                        <svg class="h-10 w-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                        <p class="text-sm font-semibold text-gray-900">You're all caught up</p>
                        <p class="text-xs text-gray-500">New order, listing, and message alerts will show up here.</p>
                    </div>
                </template>

                {{-- Items --}}
                <ul class="divide-y divide-gray-100" role="list">
                    <template x-for="item in items" :key="item.id">
                        <li class="relative border-l-2 border-transparent" :class="item.read ? '' : 'border-brand/60 bg-brand/5'">
                            <a
                                :href="item.href"
                                @click="openItem(item, $event)"
                                class="flex min-w-0 items-start gap-3 py-2.5 pl-3 pr-10 transition-colors hover:bg-gray-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-brand"
                            >
                                <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full" :class="item.read ? 'bg-transparent' : 'bg-brand'" aria-hidden="true"></span>
                                <span class="min-w-0 flex-1">
                                    <span class="block text-xs" :class="item.read ? 'font-medium text-gray-600' : 'font-bold text-gray-900'" x-text="item.title"></span>
                                    <span class="mt-0.5 block text-xs text-gray-500 line-clamp-2" x-text="item.message"></span>
                                    <span class="mt-1 block text-[10px] font-medium uppercase tracking-wider text-gray-400" x-text="item.time"></span>
                                </span>
                            </a>
                            <button
                                type="button"
                                @click="dismiss(item.id)"
                                :aria-label="'Dismiss notification: ' + item.title"
                                class="absolute right-2 top-2 rounded-full p-1.5 text-gray-300 transition-colors hover:bg-red-50 hover:text-red-500 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand"
                            >
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </li>
                    </template>
                </ul>
            </div>
        </div>
    </div>
</div>

