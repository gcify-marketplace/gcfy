{{-- Shared chat bubble. Expects the chatBox() scope plus: m (message), i (index), name, avatar, showTimes.
     Message text is always rendered with x-text (never as HTML), so nothing a user types can run as code. --}}

<div>
    {{-- Day divider: Today / Yesterday / Nov 27 (m.day comes from ChatService::message). --}}
    <template x-if="dayChanged(i)">
        <div class="my-3 flex items-center gap-2" role="separator">
            <span class="h-px flex-1 bg-gray-200"></span>
            <span class="text-[10px] font-semibold uppercase tracking-wide text-gray-400" x-text="m.day"></span>
            <span class="h-px flex-1 bg-gray-200"></span>
        </div>
    </template>
    <template x-if="senderChanged(i)">
        <p class="mb-1 text-[10px] text-gray-400" :class="m.from === 'me' ? 'text-right' : ''" x-text="m.from === 'me' ? 'You' : name"></p>
    </template>
    <div :class="m.from === 'me' ? 'flex justify-end' : 'flex items-end justify-start gap-2'">
        <span x-show="m.from !== 'me'" class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-gray-200 text-[9px] font-bold text-gray-500" x-text="avatar" aria-hidden="true"></span>
        {{-- Emoji-only messages show big, without a bubble (like Messenger). --}}
        <div x-show="isEmojiOnly(m.body)" class="text-4xl leading-tight" :class="m.pending ? 'opacity-60' : ''" x-text="m.body"></div>
        <div x-show="!isEmojiOnly(m.body)"
             class="max-w-[75%] whitespace-pre-wrap break-words rounded-2xl px-3 py-2 text-sm [overflow-wrap:anywhere]"
             :class="[m.from === 'me' ? 'bg-brand text-white rounded-br-md' : 'bg-gray-100 text-gray-900 rounded-bl-md', m.pending ? 'opacity-60' : '']"
             x-text="m.body"></div>
    </div>
    <p x-show="showTimes || m.pending" x-cloak class="mt-0.5 text-[9px] text-gray-400" :class="m.from === 'me' ? 'text-right' : 'text-left'" x-text="m.time"></p>
</div>
