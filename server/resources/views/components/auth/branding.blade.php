<div class="relative flex flex-col justify-center h-full w-full overflow-hidden bg-cover bg-center backdrop-blur-md p-6 sm:p-8 lg:p-10 text-center text-gray-900"
     style="background-image: url('{{ asset('images/auth/bg-pattern.png') }}');">

    {{-- Lighter, more opaque tint over the shared campus background --}}
    <div class="absolute inset-0 pointer-events-none bg-brand-light/65"></div>

    {{-- Logo at the top --}}
    <div class="relative z-10 self-center w-48 max-w-full overflow-hidden" style="aspect-ratio: 1080 / 780;">
        <img src="{{ asset('images/auth/gclogoWtagline.png') }}" alt="GCfy" class="w-48 h-auto max-w-full mx-auto" style="margin-top: -13%;">
    </div>

    {{-- Mission + Vision group, centered in the middle --}}
    <div class="relative z-10 mt-8 flex flex-col gap-6">
        <div>
            <h2 class="text-base sm:text-lg font-bold text-brand">Mission</h2>
            <p class="mx-auto mt-2 max-w-md text-sm font-medium text-gray-900">To become a trusted and leading e-commerce platform within Gordon College, providing a secure and convenient digital marketplace where students, faculty, staff, and recognized organizations can connect, buy, sell, and exchange products and services while fostering innovation, entrepreneurship, and a responsible digital commerce community. </p>
        </div>

        <div>
            <h2 class="text-base sm:text-lg font-bold text-brand">Vision</h2>
            <p class="mx-auto mt-2 max-w-md text-sm font-medium text-gray-900">To provide a secure, accessible, and reliable e-commerce platform for the Gordon College community that simplifies online buying and selling of products and services. GC Marketplace is committed to protecting user information, promoting safe and transparent digital transactions, supporting student entrepreneurship, and providing opportunities for members of the College community to grow and participate in responsible  e-commerce.</p>
        </div>
    </div>

    <div class="relative z-10 mt-8 self-center flex items-center gap-2">
        <span class="h-2 w-2 rounded-full bg-brand"></span>
        <span class="h-2 w-2 rounded-full bg-brand/40"></span>
        <span class="h-2 w-2 rounded-full bg-brand/40"></span>
    </div>
</div>
