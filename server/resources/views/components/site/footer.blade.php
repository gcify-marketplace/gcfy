{{-- Modern, professional footer following the mockup design.
     Layout: 4-column grid (About, GCfy, Categories, Support) with social links and copyright. --}}
<footer class="mt-auto w-full shrink-0 bg-[#04120C] text-white pt-20 pb-10 px-4 border-t border-white/5">
    <div class="max-w-7xl mx-auto">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 mb-20">

            {{-- Column 1: Brand & About --}}
            <div class="flex flex-col gap-6">
                <div class="flex items-center gap-3">
                    @php
                        $footerLogo = 'images/landingPage/GCfy Logo white.png';
                    @endphp
                    @if (file_exists(public_path($footerLogo)))
                        <img src="{{ asset($footerLogo) }}" alt="GCfy Logo" class="h-10 w-auto object-contain" loading="lazy" decoding="async">
                    @else
                        {{-- TODO(manual): GCfy Logo white.png missing; using text fallback --}}
                        <div class="w-10 h-10 rounded-lg bg-brand flex items-center justify-center text-white font-bold text-sm">GC</div>
                    @endif
                    <div>
                        <span class="text-xl font-bold tracking-tight block">{{ config('app.name', 'GCfy') }}</span>
                        {{-- TODO(manual): footer tagline copy --}}
                    </div>
                </div>
                <p class="text-white/70 text-sm leading-relaxed max-w-xs">
                    GC Marketplace. The campus-exclusive marketplace for Gordon College students in Olongapo City.
                </p>
                <div class="flex flex-wrap gap-3">
                    {{-- Social Icons (SVG) — href="#" placeholders; replace with real URLs manually. --}}
                    {{-- TikTok --}}
                    <a href="#" aria-label="TikTok" class="w-9 h-9 rounded-full bg-white/10 flex items-center justify-center hover:bg-brand transition-colors">
                        <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M19.59 6.69a4.83 4.83 0 01-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 01-5.2 1.74 2.89 2.89 0 012.31-4.64 2.93 2.93 0 01.88.13V9.4a6.84 6.84 0 00-1-.05A6.33 6.33 0 005 20.1a6.34 6.34 0 0010.86-4.43v-7a8.16 8.16 0 004.77 1.52v-3.4a4.85 4.85 0 01-1-.1z"/></svg>
                    </a>
                    {{-- GitHub --}}
                    <a href="#" aria-label="GitHub" class="w-9 h-9 rounded-full bg-white/10 flex items-center justify-center hover:bg-brand transition-colors">
                        <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M12 .297c-6.63 0-12 5.373-12 12 0 5.303 3.438 9.8 8.205 11.385.6.113.82-.258.82-.577 0-.285-.01-1.04-.015-2.04-3.338.724-4.042-1.61-4.042-1.61C4.422 18.07 3.633 17.7 3.633 17.7c-1.087-.744.084-.729.084-.729 1.205.084 1.838 1.236 1.838 1.236 1.07 1.835 2.809 1.305 3.495.998.108-.776.417-1.305.76-1.605-2.665-.3-5.466-1.332-5.466-5.93 0-1.31.465-2.38 1.235-3.22-.135-.303-.54-1.523.105-3.176 0 0 1.005-.322 3.3 1.23.96-.267 1.98-.399 3-.405 1.02.006 2.04.138 3 .405 2.28-1.552 3.285-1.23 3.285-1.23.645 1.653.24 2.873.12 3.176.765.84 1.23 1.91 1.23 3.22 0 4.61-2.805 5.625-5.475 5.92.42.36.81 1.096.81 2.22 0 1.606-.015 2.896-.015 3.286 0 .315.21.69.825.57C20.565 22.092 24 17.592 24 12.297c0-6.627-5.373-12-12-12"/></svg>
                    </a>
                    {{-- LinkedIn --}}
                    <a href="#" aria-label="LinkedIn" class="w-9 h-9 rounded-full bg-white/10 flex items-center justify-center hover:bg-brand transition-colors">
                        <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
                    </a>
                    {{-- Instagram --}}
                    <a href="#" aria-label="Instagram" class="w-9 h-9 rounded-full bg-white/10 flex items-center justify-center hover:bg-brand transition-colors">
                        <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>
                    </a>
                    {{-- Facebook --}}
                    <a href="#" aria-label="Facebook" class="w-9 h-9 rounded-full bg-white/10 flex items-center justify-center hover:bg-brand transition-colors">
                        <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                    </a>
                    {{-- Google --}}
                    <a href="#" aria-label="Google" class="w-9 h-9 rounded-full bg-white/10 flex items-center justify-center hover:bg-brand transition-colors">
                        <svg class="w-4 h-4" viewBox="0 0 24 24"><path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/><path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/><path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/><path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/></svg>
                    </a>
                </div>
            </div>

            {{-- Column 2: GCfy --}}
            <div class="flex flex-col gap-6">
                <h4 class="text-lg font-bold text-white">GCfy</h4>
                <ul class="flex flex-col gap-4">
                    <li><a href="#" class="text-white/60 hover:text-white transition-colors text-sm">About</a></li>
                    <li><a href="#" class="text-white/60 hover:text-white transition-colors text-sm">How it works</a></li>
                    <li><a href="#" class="text-white/60 hover:text-white transition-colors text-sm">Sell on GCfy</a></li>
                    <li><a href="#" class="text-white/60 hover:text-white transition-colors text-sm">Become a partner</a></li>
                </ul>
            </div>

            {{-- Column 3: Categories --}}
            <div class="flex flex-col gap-6">
                <h4 class="text-lg font-bold text-white">Categories</h4>
                <ul class="flex flex-col gap-4">
                    <li><a href="#" class="text-white/60 hover:text-white transition-colors text-sm">School Uniform</a></li>
                    <li><a href="#" class="text-white/60 hover:text-white transition-colors text-sm">Electronics</a></li>
                    <li><a href="#" class="text-white/60 hover:text-white transition-colors text-sm">Books</a></li>
                    <li><a href="#" class="text-white/60 hover:text-white transition-colors text-sm">School Supplies</a></li>
                </ul>
            </div>

            {{-- Column 4: Support --}}
            <div class="flex flex-col gap-6">
                <h4 class="text-lg font-bold text-white">Support</h4>
                <ul class="flex flex-col gap-4">
                    <li><a href="#" class="text-white/60 hover:text-white transition-colors text-sm">Help center</a></li>
                    <li><a href="#" class="text-white/60 hover:text-white transition-colors text-sm">Safe meetup tips</a></li>
                    <li><a href="#" class="text-white/60 hover:text-white transition-colors text-sm">Contact admin</a></li>
                    <li><a href="#" class="text-white/60 hover:text-white transition-colors text-sm">Terms and privacy</a></li>
                </ul>
            </div>
        </div>

        {{-- Bottom Bar --}}
        <div class="border-t border-white/10 pt-8 text-center">
            <p class="text-white/40 text-xs leading-relaxed">
                GCfy is exclusive to Gordon College. More Olongapo City schools coming later. &copy; {{ date('Y') }} GCfy.
            </p>
        </div>
    </div>
</footer>
