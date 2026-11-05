@php
    $articles = [
        ['title' => 'The Ultimate Thrift Guide', 'excerpt' => 'Learn how to spot hidden gems in the School Uniform and Books categories for the lowest prices.', 'url' => '#'],
        ['title' => 'Safe Meetup Spots on Campus', 'excerpt' => 'A breakdown of the best, well-lit places to meet buyers and sellers around Gordon College.', 'url' => '#'],
        ['title' => 'Student Seller Spotlight', 'excerpt' => 'Read how a fellow CCS student turned their digital art skills into a thriving side hustle on GCfy.', 'url' => '#'],
    ];
@endphp
<x-about.layout active="blog" eyebrow="CAMPUS STORIES & TIPS" title="The GCfy Community Hub." subtitle="Discover success stories from student sellers, guides on how to stay safe on campus, and tips for finding the best deals." meta="A community guideline for Gordon College">
    <x-about.hero src="images/aboutPage/olongapo-community.jpg" caption="How to do a Safe Meetup at the GC Annex" />
    <h2 class="text-2xl font-bold text-gray-900 mt-10 mb-4">Latest Articles</h2>
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        @foreach($articles as $article)
            <x-about.card :title="$article['title']">
                {{ $article['excerpt'] }}
            </x-about.card>
        @endforeach
    </div>
    <div class="mt-8">
        <x-about.callout title="Want to be featured?">Send us your campus selling stories or safe meetup tips, and we might feature you on the hub!</x-about.callout>
    </div>
</x-about.layout>