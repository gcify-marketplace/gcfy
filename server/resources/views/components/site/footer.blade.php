<footer class="bg-brand text-white mt-12">
    <div class="max-w-7xl mx-auto px-4 py-6 flex flex-col sm:flex-row items-center justify-between gap-2 text-sm">
        <p>&copy; {{ date('Y') }} {{ config('app.name', 'GCfy') }}</p>
        <nav class="space-x-4">
            {{-- TODO(manual): real URLs once these pages exist --}}
            <a href="#" class="hover:underline">Contact Support</a>
            <a href="#" class="hover:underline">Terms and Agreement</a>
        </nav>
    </div>
</footer>
