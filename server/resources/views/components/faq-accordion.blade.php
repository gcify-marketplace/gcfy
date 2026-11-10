@props(['items' => []])

<div x-data="{ open: null }" class="divide-y divide-gray-200 rounded-2xl border border-gray-200 bg-white">
    @foreach ($items as $i => $item)
        @php
            $panelId = 'faq-panel-' . $i;
            $buttonId = 'faq-button-' . $i;
        @endphp
        <div class="px-5 py-4" x-show="$store.support.matches('{{ addslashes($item['question']) }} {{ addslashes($item['answer']) }}')" x-cloak>
            <button
                id="{{ $buttonId }}"
                type="button"
                @click="open = (open === {{ $i }} ? null : {{ $i }})"
                :aria-expanded="open === {{ $i }}"
                aria-controls="{{ $panelId }}"
                class="flex w-full min-h-[44px] items-center justify-between gap-4 text-left"
            >
                <span class="text-sm font-bold text-gray-900">{{ $item['question'] }}</span>
                <svg
                    class="h-5 w-5 shrink-0 text-gray-500 transition-transform duration-200 motion-reduce:transform-none"
                    :class="open === {{ $i }} ? 'rotate-180' : ''"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                    aria-hidden="true"
                >
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
            </button>

            <div
                id="{{ $panelId }}"
                role="region"
                aria-labelledby="{{ $buttonId }}"
                x-show="open === {{ $i }}"
                x-collapse
                x-cloak
                class="mt-3 text-sm leading-relaxed text-gray-600"
            >
                {{ $item['answer'] }}
            </div>
        </div>
    @endforeach
</div>
