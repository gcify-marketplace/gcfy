<footer class="bg-brand text-white mt-20">
    <div class="max-w-7xl mx-auto px-6 lg:px-10 py-12 flex flex-col sm:flex-row items-center justify-between gap-6 text-sm">
        <p class="text-white/80">&copy; {{ date('Y') }} {{ config('app.name', 'GCfy') }}</p>
        <nav class="flex flex-wrap items-center gap-6">
            {{-- TODO(manual): real URLs once these pages exist --}}
            <a href="#" class="text-white/80 hover:text-white transition-colors">Contact Support</a>
            <a href="#" class="text-white/80 hover:text-white transition-colors">Terms and Agreement</a>
        </nav>
    </div>
</footer>
