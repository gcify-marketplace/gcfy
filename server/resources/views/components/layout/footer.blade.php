<footer class="bg-[#04120C] text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-16">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-10">
            {{-- Column 1: Brand + Socials --}}
            <div class="space-y-4">
                <a href="{{ route('home') }}" class="inline-block">
                    <img src="{{ asset('images/auth/GCfy Logo white.png') }}" alt="GCfy" loading="lazy" decoding="async" class="h-10 sm:h-12 w-auto">
                </a>
                <p class="text-sm text-white/70 leading-relaxed max-w-xs">
                    {{-- TODO(manual): replace with real tagline from config --}}
                    {{ config('app.name', 'GCfy') }} is a campus-exclusive marketplace for Gordon College students.
                </p>
                <div class="flex flex-wrap gap-3 pt-2">
                    @php
                        $socials = [
                            ['label' => 'TikTok', 'href' => '#', 'path' => 'M19.59 6.69a4.83 4.83 0 01-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 01-2.88 2.5 2.89 2.89 0 01-2.89-2.89 2.89 2.89 0 012.89-2.89c.28 0 .54.04.79.1v-3.5a6.37 6.37 0 00-.79-.05A6.34 6.34 0 003.15 15.2 6.34 6.34 0 009.49 21.5a6.34 6.34 0 006.34-6.34V8.87a8.18 8.18 0 004.76 1.52V6.94a4.84 4.84 0 01-1-.25z'],
                            ['label' => 'GitHub', 'href' => '#', 'path' => 'M12 .5C5.37.5 0 5.74 0 12.2c0 5.18 3.44 9.57 8.2 11.12.6.11.82-.25.82-.56 0-.28-.01-1.02-.02-2-3.34.71-4.04-1.58-4.04-1.58-.55-1.36-1.33-1.72-1.33-1.72-1.09-.73.08-.71.08-.71 1.2.08 1.84 1.2 1.84 1.2 1.07 1.79 2.8 1.27 3.49.97.11-.75.42-1.27.76-1.56-2.67-.29-5.47-1.3-5.47-5.8 0-1.28.47-2.33 1.24-3.15-.12-.3-.54-1.52.12-3.18 0 0 1.01-.32 3.3 1.2a11.5 11.5 0 016 0c2.28-1.52 3.29-1.2 3.29-1.2.66 1.66.24 2.88.12 3.18.77.82 1.24 1.87 1.24 3.15 0 4.51-2.81 5.5-5.49 5.79.43.36.81 1.09.81 2.2 0 1.59-.01 2.87-.01 3.26 0 .31.22.68.83.56C20.56 21.76 24 17.38 24 12.2 24 5.74 18.63.5 12 .5z'],
                            ['label' => 'LinkedIn', 'href' => '#', 'path' => 'M20.45 20.45h-3.56v-5.57c0-1.33-.02-3.04-1.85-3.04-1.85 0-2.13 1.45-2.13 2.94v5.67H9.35V9h3.41v1.56h.05c.48-.9 1.64-1.85 3.37-1.85 3.6 0 4.27 2.37 4.27 5.46v6.28zM5.34 7.43a2.06 2.06 0 110-4.13 2.06 2.06 0 010 4.13zM7.12 20.45H3.56V9h3.56v11.45zM22.22 0H1.77C.79 0 0 .77 0 1.73v20.54C0 23.23.79 24 1.77 24h20.45c.98 0 1.78-.77 1.78-1.73V1.73C24 .77 23.2 0 22.22 0z'],
                            ['label' => 'Instagram', 'href' => '#', 'path' => 'M12 2.16c3.2 0 3.58.01 4.85.07 1.17.05 1.8.24 2.23.4.56.22.96.48 1.38.9.42.42.68.82.9 1.38.16.42.35 1.05.4 2.23.06 1.27.07 1.65.07 4.85s-.01 3.58-.07 4.85c-.05 1.17-.24 1.8-.4 2.23-.22.56-.48.96-.9 1.38-.42.42-.82.68-1.38.9-.42.16-1.05.35-2.23.4-1.27.06-1.65.07-4.85.07s-3.58-.01-4.85-.07c-1.17-.05-1.8-.24-2.23-.4-.56-.22-.96-.48-1.38-.9-.42-.42-.68-.82-.9-1.38-.16-.42-.35-1.05-.4-2.23C2.17 15.58 2.16 15.2 2.16 12s.01-3.58.07-4.85c.05-1.17.24-1.8.4-2.23.22-.56.48-.96.9-1.38.42-.42.82-.68 1.38-.9.42-.16 1.05-.35 2.23-.4C8.42 2.17 8.8 2.16 12 2.16zm0-2.16C8.74 0 8.33.01 7.05.07 5.78.13 4.9.33 4.14.63c-.78.3-1.46.72-2.13 1.38C1.35 2.68.93 3.35.63 4.14.33 4.9.13 5.78.07 7.05.01 8.33 0 8.74 0 12s.01 3.67.07 4.95c.06 1.27.26 2.15.56 2.93.3.78.72 1.46 1.38 2.13.67.67 1.34 1.08 2.13 1.38.78.3 1.66.5 2.93.56C8.33 23.99 8.74 24 12 24s3.67-.01 4.95-.07c1.27-.06 2.15-.26 2.93-.56.78-.3 1.46-.72 2.13-1.38.67-.67 1.08-1.34 1.38-2.13.3-.78.5-1.66.56-2.93.06-1.28.07-1.69.07-4.95s-.01-3.67-.07-4.95c-.06-1.27-.26-2.15-.56-2.93-.3-.78-.72-1.46-1.38-2.13-.67-.67-1.34-1.08-2.13-1.38-.78-.3-1.66-.5-2.93-.56C15.67.01 15.26 0 12 0zm0 5.84a6.16 6.16 0 100 12.32 6.16 6.16 0 000-12.32zm0 10.16a4 4 0 110-8 4 4 0 010 8zm6.4-11.85a1.44 1.44 0 100 2.88 1.44 1.44 0 000-2.88z'],
                            ['label' => 'Facebook', 'href' => '#', 'path' => 'M24 12.07C24 5.41 18.63 0 12 0S0 5.41 0 12.07C0 18.1 4.39 23.1 10.13 24v-8.44H7.08v-3.49h3.05V9.41c0-3.02 1.79-4.69 4.53-4.69 1.31 0 2.68.24 2.68.24v2.95h-1.51c-1.49 0-1.95.93-1.95 1.88v2.26h3.33l-.53 3.49h-2.8V24C19.61 23.1 24 18.1 24 12.07z'],
                            ['label' => 'Google', 'href' => '#', 'path' => 'M21.8 10.4h-9.6v3.4h5.5c-.2 1.4-1.5 4.1-5.5 4.1-3.3 0-6-2.7-6-6.1s2.7-6.1 6-6.1c1.9 0 3.1.8 3.8 1.5l2.6-2.5C16.8 3.1 14.6 2.2 12.2 2.2 6.8 2.2 2.4 6.6 2.4 12s4.4 9.8 9.8 9.8c5.7 0 9.4-4 9.4-9.6 0-.6-.1-1.1-.2-1.8z'],
                        ];
                    @endphp
                    @foreach($socials as $s)
                        <a href="{{ $s['href'] }}" aria-label="{{ $s['label'] }}"
                           class="w-9 h-9 rounded-full bg-white/10 hover:bg-white/20 flex items-center justify-center transition-colors">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="{{ $s['path'] }}"></path></svg>
                        </a>
                    @endforeach
                </div>
            </div>

            {{-- Mobile accordion block (link columns collapse on < md) --}}
            <div class="space-y-3 md:hidden">
                <details class="rounded-2xl border border-white/10 bg-white/5 overflow-hidden">
                    <summary class="flex min-h-[44px] cursor-pointer items-center justify-between gap-2 px-4 py-3 text-sm font-bold uppercase tracking-wider text-white/90">Quick Links<svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg></summary>
                    <ul class="space-y-1 border-t border-white/10 px-4 py-3 text-sm text-white/70">
                        <li><a href="{{ route('products.index') }}" class="block min-h-[44px] py-2 hover:text-white transition-colors">Products</a></li>
                        <li><a href="{{ route('about') }}" class="block min-h-[44px] py-2 hover:text-white transition-colors">About Us</a></li>
                        <li><a href="{{ route('academic-integrity') }}" class="block min-h-[44px] py-2 hover:text-white transition-colors">Academic Integrity</a></li>
                    </ul>
                </details>

                <details class="rounded-2xl border border-white/10 bg-white/5 overflow-hidden">
                    <summary class="flex min-h-[44px] cursor-pointer items-center justify-between gap-2 px-4 py-3 text-sm font-bold uppercase tracking-wider text-white/90">Support<svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg></summary>
                    <ul class="space-y-1 border-t border-white/10 px-4 py-3 text-sm text-white/70">
                        <li><a href="{{ route('support.help-center') }}" class="block min-h-[44px] py-2 hover:text-white transition-colors">Help Center</a></li>
                        <li><a href="{{ route('support.customer-support') }}" class="block min-h-[44px] py-2 hover:text-white transition-colors">Customer Support</a></li>
                        <li><a href="{{ route('support.contact') }}" class="block min-h-[44px] py-2 hover:text-white transition-colors">Contact Us</a></li>
                        <li><a href="{{ route('about.terms') }}" class="block min-h-[44px] py-2 hover:text-white transition-colors">Terms &amp; Agreement</a></li>
                        <li><a href="{{ route('about.privacy') }}" class="block min-h-[44px] py-2 hover:text-white transition-colors">Privacy Policy</a></li>
                        <li><a href="{{ route('about.cookie-settings') }}" class="block min-h-[44px] py-2 hover:text-white transition-colors">Cookie Settings</a></li>
                    </ul>
                </details>

                <details class="rounded-2xl border border-white/10 bg-white/5 overflow-hidden">
                    <summary class="flex min-h-[44px] cursor-pointer items-center justify-between gap-2 px-4 py-3 text-sm font-bold uppercase tracking-wider text-white/90">Account<svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg></summary>
                    <ul class="space-y-1 border-t border-white/10 px-4 py-3 text-sm text-white/70">
                        @auth
                            <li><a href="{{ route('profile.edit') }}" class="block min-h-[44px] py-2 hover:text-white transition-colors">My Profile</a></li>
                            <li><a href="{{ route('dashboard') }}" class="block min-h-[44px] py-2 hover:text-white transition-colors">Dashboard</a></li>
                        @else
                            <li><a href="{{ route('login') }}" class="block min-h-[44px] py-2 hover:text-white transition-colors">Log In</a></li>
                            <li><a href="{{ route('register') }}" class="block min-h-[44px] py-2 hover:text-white transition-colors">Register</a></li>
                        @endauth
                        <li><a href="{{ route('cart.index') }}" class="block min-h-[44px] py-2 hover:text-white transition-colors">Cart</a></li>
                    </ul>
                </details>
            </div>

            {{-- Column 2: Quick Links --}}
            <div class="hidden md:contents">
            <div>
                <h3 class="text-sm font-bold uppercase tracking-wider text-white/90 mb-4">Quick Links</h3>
                <ul class="space-y-2 text-sm text-white/70">
                    <li><a href="{{ route('products.index') }}" class="hover:text-white transition-colors">Products</a></li>
                    <li><a href="{{ route('about') }}" class="hover:text-white transition-colors">About Us</a></li>
                    <li><a href="{{ route('academic-integrity') }}" class="hover:text-white transition-colors">Academic Integrity</a></li>
                </ul>
            </div>

            {{-- Column 3: Support --}}
            <div>
                <h3 class="text-sm font-bold uppercase tracking-wider text-white/90 mb-4">Support</h3>
                <ul class="space-y-2 text-sm text-white/70">
                    <li><a href="#" class="hover:text-white transition-colors">Contact Support</a></li>
                    <li><a href="{{ route('about.terms') }}" class="hover:text-white transition-colors">Terms &amp; Agreement</a></li>
                    <li><a href="{{ route('about.privacy') }}" class="hover:text-white transition-colors">Privacy Policy</a></li>
                    <li><a href="{{ route('about.cookie-settings') }}" class="hover:text-white transition-colors">Cookie Settings</a></li>
                </ul>
            </div>

            {{-- Column: Support (Help Center) --}}
            <div>
                <h3 class="text-sm font-bold uppercase tracking-wider text-white/90 mb-4">Support</h3>
                <ul class="space-y-2 text-sm text-white/70">
                    <li><a href="{{ route('support.help-center') }}" class="hover:text-white transition-colors">Help Center</a></li>
                    <li><a href="{{ route('support.customer-support') }}" class="hover:text-white transition-colors">Customer Support</a></li>
                    <li><a href="{{ route('support.contact') }}" class="hover:text-white transition-colors">Contact Us</a></li>
                </ul>
            </div>

            {{-- Column 4: Account --}}
            <div>
                <h3 class="text-sm font-bold uppercase tracking-wider text-white/90 mb-4">Account</h3>
                <ul class="space-y-2 text-sm text-white/70">
                    @auth
                        <li><a href="{{ route('profile.edit') }}" class="hover:text-white transition-colors">My Profile</a></li>
                        <li><a href="{{ route('dashboard') }}" class="hover:text-white transition-colors">Dashboard</a></li>
                    @else
                        <li><a href="{{ route('login') }}" class="hover:text-white transition-colors">Log In</a></li>
                        <li><a href="{{ route('register') }}" class="hover:text-white transition-colors">Register</a></li>
                    @endauth
                    <li><a href="{{ route('cart.index') }}" class="hover:text-white transition-colors">Cart</a></li>
                </ul>
            </div>
            </div>

        <div class="mt-12 pt-6 border-t border-white/10 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-white/50">
            <p>&copy; {{ date('Y') }} {{ config('app.name', 'GCfy') }}. All rights reserved.</p>
            <p>Gordon College &middot; Olongapo City</p>
        </div>
    </div>
</footer>
