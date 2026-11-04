<x-main-layout>
    <div class="max-w-7xl mx-auto px-4 py-12 flex flex-col lg:flex-row gap-12">
        <!-- Sidebar Navigation -->
        <aside class="w-full lg:w-64 flex-shrink-0">
            <div class="sticky top-24">
                <h4 class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-6">Information</h4>
                <nav class="flex flex-col gap-3">
                    <a href="{{ route('about') }}" class="text-sm text-gray-600 hover:text-brand transition pl-3 border-l-2 border-transparent hover:border-brand">About Us</a>
                    <a href="{{ route('academic-integrity') }}" class="text-sm text-gray-600 hover:text-brand transition pl-3 border-l-2 border-transparent hover:border-brand">Academic Integrity</a>
                    <a href="{{ route('blog') }}" class="text-sm font-bold text-gray-900 border-l-2 border-brand pl-3">Blog</a>
                    <a href="#" class="text-sm text-gray-600 hover:text-brand transition pl-3 border-l-2 border-transparent hover:border-brand">Legal</a>
                    <a href="#" class="text-sm text-gray-600 hover:text-brand transition pl-3 border-l-2 border-transparent hover:border-brand">Terms</a>
                    <a href="#" class="text-sm text-gray-600 hover:text-brand transition pl-3 border-l-2 border-transparent hover:border-brand">Privacy Policy</a>
                    <a href="#" class="text-sm text-gray-600 hover:text-brand transition pl-3 border-l-2 border-transparent hover:border-brand">Cookie Settings</a>
                    <a href="#" class="text-sm text-gray-600 hover:text-brand transition pl-3 border-l-2 border-transparent hover:border-brand">Cookie Statement</a>
                    <a href="#" class="text-sm text-gray-600 hover:text-brand transition pl-3 border-l-2 border-transparent hover:border-brand">Copyright & DSA</a>
                </nav>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1">
            <div x-data="reveal" :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-6'" class="mb-8 transition-all duration-700 ease-out">
                <span class="text-xs font-bold text-brand uppercase tracking-widest">Campus Stories & Tips</span>
                <h1 class="text-4xl md:text-5xl font-extrabold text-gray-900 mt-2 leading-tight">
                    The GCfy Community Hub.
                </h1>
                <p class="text-gray-600 mt-6 text-lg max-w-3xl leading-relaxed">
                    Discover success stories from student sellers, guides on how to stay safe on campus, and tips for finding the best deals.
                </p>
                <div class="mt-6 flex items-center gap-2 text-sm font-medium text-gray-700">
                    <div class="w-2 h-2 bg-brand rounded-full"></div>
                    A community guideline for Gordon College
                </div>
            </div>

            <!-- Hero Image -->
            <div x-data="reveal" data-reveal-delay="100" :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-8'" class="relative rounded-3xl overflow-hidden shadow-xl border border-gray-100 mb-12 transition-all duration-700 ease-out">
                <div class="w-full h-64 md:h-80 lg:h-96">
                    <img src="{{ asset('images/landingPage/olongapoSection.jpg') }}" alt="Community Hub" class="w-full h-full object-cover transition-transform duration-700 hover:scale-105">
                </div>
                <div class="absolute bottom-6 left-6">
                    <span class="px-4 py-2 bg-black/60 backdrop-blur-sm text-white text-xs font-medium rounded-lg">
                        How to do a Safe Meetup at the GC Annex
                    </span>
                </div>
            </div>

            <!-- Blog Section -->
            <section class="pt-4">
                <h2 x-data="reveal" :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-6'" class="text-2xl font-bold text-gray-900 mb-8 transition-all duration-700 ease-out">Latest Articles</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <!-- Article 1 -->
                    <div x-data="reveal" data-reveal-delay="0" :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-8'" class="p-6 bg-white border border-gray-100 rounded-2xl shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300">
                        <h3 class="font-bold text-brand mb-3">The Ultimate Thrift Guide</h3>
                        <p class="text-sm text-gray-600 leading-relaxed">
                            Learn how to spot hidden gems in the School Uniform and Books categories for the lowest prices.
                        </p>
                    </div>
                    <!-- Article 2 -->
                    <div x-data="reveal" data-reveal-delay="100" :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-8'" class="p-6 bg-white border border-gray-100 rounded-2xl shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300">
                        <h3 class="font-bold text-brand mb-3">Safe Meetup Spots on Campus</h3>
                        <p class="text-sm text-gray-600 leading-relaxed">
                            A breakdown of the best, well-lit places to meet buyers and sellers around Gordon College.
                        </p>
                    </div>
                    <!-- Article 3 -->
                    <div x-data="reveal" data-reveal-delay="200" :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-8'" class="p-6 bg-white border border-gray-100 rounded-2xl shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300">
                        <h3 class="font-bold text-brand mb-3">Student Seller Spotlight</h3>
                        <p class="text-sm text-gray-600 leading-relaxed">
                            Read how a fellow CCS student turned their digital art skills into a thriving side hustle on GCfy.
                        </p>
                    </div>
                </div>

                <!-- Feature Banner -->
                <div x-data="reveal" data-reveal-delay="150" :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-8'" class="mt-8 p-6 bg-green-100 rounded-2xl flex items-start gap-4 border border-green-100 transition-all duration-700 ease-out hover:shadow-md">
                    <div class="w-6 h-6 bg-green-600 text-white rounded-full flex items-center justify-center flex-shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    </div>
                    <div>
                        <h4 class="font-bold text-gray-900">Want to be featured?</h4>
                        <p class="text-sm text-gray-700 mt-1">
                            Send us your campus selling stories or safe meetup tips, and we might feature you on the hub!
                        </p>
                    </div>
                </div>
            </section>
        </main>
    </div>
</x-main-layout>