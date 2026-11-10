{{-- Shared chat bubble. Expects the chat() scope plus: m (message), i (index), name, avatar, showTimes. --}}

<div>
    <template x-if="senderChanged(i)">
        <p class="text-[10px] text-gray-400 mb-1" :class="m.from === 'me' ? 'text-right' : ''" x-text="m.from === 'me' ? 'You' : name"></p>
    </template>
    <div :class="m.from === 'me' ? 'flex justify-end' : 'flex justify-start items-end gap-2'">
        <span x-show="m.from !== 'me'" class="h-6 w-6 shrink-0 rounded-full bg-gray-200 flex items-center justify-center text-[9px] font-bold text-gray-500" x-text="avatar" aria-hidden="true"></span>
        <div class="max-w-[75%] break-words rounded-2xl px-3 py-2 text-sm"
             :class="m.from === 'me' ? 'bg-brand text-white rounded-br-md' : 'bg-gray-100 text-gray-900 rounded-bl-md'"
             x-text="m.body"></div>
    </div>
    <p x-show="showTimes" x-cloak class="mt-0.5 text-[9px] text-gray-400" :class="m.from === 'me' ? 'text-right' : 'text-left'" x-text="m.time"></p>
</div>
