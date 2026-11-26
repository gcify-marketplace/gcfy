{{-- Help center guide page. Content: config/support.php "articles" (SupportController@article). --}}
<x-about.layout active="support.help-center" :eyebrow="strtoupper($article['category'])" :title="$article['title']" :subtitle="$article['excerpt']">
    <article class="space-y-4 text-sm leading-relaxed text-gray-700">
        <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">{{ $article['read_time'] }}</p>
        @foreach ($article['body'] ?? [] as $paragraph)
            <p>{{ $paragraph }}</p>
        @endforeach
    </article>

    <div class="mt-8 rounded-2xl bg-gray-100 p-6">
        <h3 class="text-sm font-bold text-gray-900">Still need help?</h3>
        <p class="mt-2 text-sm text-gray-600">Ask the GC Campus Helpbot, or <a href="{{ route('support.contact') }}" class="font-bold text-brand hover:underline">send us a ticket</a>.</p>
    </div>

    @if ($others)
        <div class="mt-8">
            <h3 class="text-sm font-bold text-gray-900">More guides</h3>
            <ul class="mt-3 space-y-2">
                @foreach ($others as $other)
                    <li><a href="{{ route('support.article', $other['slug']) }}" class="text-sm font-semibold text-brand hover:underline">{{ $other['title'] }}</a></li>
                @endforeach
            </ul>
        </div>
    @endif
</x-about.layout>
