{{--
    Organization profile + storefront (CCS Student Council).

    Asset containers are intentionally empty <div>s. To use real artwork:
      - Banner/event/product: put <img src="..." class="h-full w-full object-cover"> inside,
        or add a background-image inline style to the div.
      - Each container is marked with an IMAGE comment.

    Route suggestion: GET /organizations/ccssc -> organization.show
--}}
<x-main-layout title="GCCCS Student Council | GCfy">
    <div class="bg-[#F6F7F1] pb-16">

        {{-- 1. SUB-NAVIGATION / FILTER BAR --}}
        <div class="w-full border-b border-black/5 bg-white">
            <div class="mx-auto flex max-w-[1120px] flex-col gap-3 px-4 py-3 sm:flex-row sm:items-center sm:px-6">

                {{-- College dropdown --}}
                <div class="relative shrink-0" x-data="{ open: false }">
                    <button type="button"
                            @click="open = !open"
                            :aria-expanded="open.toString()"
                            class="flex w-full items-center justify-between gap-2 rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-800 transition hover:bg-gray-50 sm:w-auto">
                        <span>CCS</span>
                        <svg class="h-4 w-4 text-gray-500 transition-transform duration-200" :class="open && 'rotate-180'"
                             fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    <div x-show="open"
                         x-cloak
                         @click.outside="open = false"
                         x-transition:enter="transition ease-out duration-150"
                         x-transition:enter-start="opacity-0 -translate-y-1"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         class="absolute left-0 z-30 mt-2 w-48 overflow-hidden rounded-lg border border-gray-200 bg-white py-1 shadow-lg">
                        @foreach (['CCS', 'CTHM', 'CBA', 'CAHS', 'CEAS'] as $college)
                            <a href="#"
                               class="block px-4 py-2 text-sm {{ $college === 'CCS' ? 'bg-brand/10 font-semibold text-brand' : 'text-gray-700 hover:bg-gray-50' }}">
                                {{ $college }}
                            </a>
                        @endforeach
                    </div>
                </div>

                {{-- Organization tabs --}}
                <nav aria-label="Organizations in CCS" class="flex flex-1 items-center gap-2 overflow-x-auto pb-1 sm:pb-0">
                    <a href="#" aria-current="page"
                       class="whitespace-nowrap rounded-full bg-[#22302A] px-4 py-2 text-[11px] font-bold uppercase tracking-wide text-white shadow-sm">
                        GCCCS Student Council
                    </a>
                    <a href="#"
                       class="whitespace-nowrap rounded-full border border-gray-300 bg-white px-4 py-2 text-[11px] font-bold uppercase tracking-wide text-gray-600 transition hover:border-gray-400 hover:text-gray-900">
                        GCCCS Elites
                    </a>
                    <a href="#"
                       class="whitespace-nowrap rounded-full border border-gray-300 bg-white px-4 py-2 text-[11px] font-bold uppercase tracking-wide text-gray-600 transition hover:border-gray-400 hover:text-gray-900">
                        GCCCS Specs
                    </a>
                    <a href="#"
                       class="whitespace-nowrap rounded-full border border-gray-300 bg-white px-4 py-2 text-[11px] font-bold uppercase tracking-wide text-gray-600 transition hover:border-gray-400 hover:text-gray-900">
                        GCCCS Images
                    </a>
                </nav>
            </div>
        </div>

        <div class="mx-auto max-w-[1120px] px-4 sm:px-6">

            {{-- 2. ORGANIZATION HERO --}}
            <div class="mt-6">
                {{-- IMAGE: full-width hero banner. Add <img> or a background-image here. --}}
                <div class="aspect-[16/5] w-full overflow-hidden rounded-2xl bg-[#E7E2D5]"></div>
            </div>

            {{-- Details card overlaps the banner --}}
            <div class="relative z-10 -mt-10 sm:-mt-14">
                <div class="rounded-2xl bg-white p-5 shadow-[0_10px_16px_-12px_rgba(0,0,0,0.45)] sm:p-7">
                    <h1 class="max-w-4xl text-[17px] font-extrabold uppercase leading-snug tracking-wide text-gray-900 sm:text-[22px]">
                        GORDON COLLEGE - COLLEGE OF COMPUTER STUDIES STUDENT COUNCIL
                    </h1>

                    <p class="mt-3 max-w-4xl text-sm leading-relaxed text-gray-600">
                        Founded in 2013, Gordon College CCS Student Council is a recognized Student Society on
                        Information Technology, Computer Science and Entertainment and Multimedia Computing.
                    </p>

                    <div class="mt-5 flex flex-col gap-2 border-t border-gray-100 pt-4 text-[10px] font-semibold uppercase tracking-[0.08em] text-gray-600 sm:flex-row sm:items-center sm:justify-between sm:text-[11px]">
                        <span>Organization Adviser: Ma'am Marielle</span>
                        <span>Members : 9 Officers &amp; 50 Committee Member</span>
                    </div>
                </div>
            </div>

            {{-- 3. EVENTS AND ACTIVITIES --}}
            <section class="mt-10">
                <h2 class="text-[13px] font-extrabold uppercase tracking-[0.14em] text-gray-900 sm:text-sm">
                    Event and Activities Launched:
                </h2>

                <div class="mt-4 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach (['Apertura 2026', 'Siklab 2026', 'Phoenix Olympiad'] as $event)
                        <article class="overflow-hidden rounded-xl bg-white shadow-[0_5px_4px_-3px_rgba(0,0,0,0.35)] transition duration-200 hover:-translate-y-1 hover:shadow-[0_9px_6px_-4px_rgba(0,0,0,0.42)]">
                            {{-- IMAGE: event thumbnail. --}}
                            <div class="aspect-[16/10] w-full overflow-hidden bg-[#E7E2D5]"></div>

                            <div class="p-4">
                                <h3 class="text-sm font-bold uppercase text-gray-900">{{ $event }}</h3>
                                <p class="mt-1 text-xs leading-relaxed text-gray-500">
                                    Short recap of the event, its activities, and the participants involved.
                                </p>
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>

            {{-- 4. PRODUCTS AND MERCH --}}
            <section class="mt-10">
                <h2 class="text-[13px] font-extrabold uppercase tracking-[0.14em] text-gray-900 sm:text-sm">
                    Products and Organization Merch
                </h2>

                {{-- Search + total counter --}}
                <div class="mt-4 flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
                    <form role="search" class="flex w-full max-w-md items-center gap-2">
                        <label for="product-search" class="sr-only">Search product</label>
                        <input id="product-search"
                               type="search"
                               name="q"
                               placeholder="Search Product"
                               class="w-full rounded-lg border border-gray-300 bg-white px-3.5 py-2 text-sm text-gray-700 placeholder:text-gray-400 focus:border-brand focus:outline-none focus:ring-2 focus:ring-brand/20" />
                        <button type="submit"
                                class="shrink-0 rounded-lg bg-blue-600 px-5 py-2 text-sm font-semibold text-white transition hover:bg-blue-700">
                            Search
                        </button>
                    </form>

                    <div class="self-start rounded-lg border border-gray-300 bg-white px-3 py-2 text-[11px] font-medium text-gray-600 lg:self-auto">
                        Total Products : 12 available items / services
                    </div>
                </div>

                {{-- Category filters --}}
                <div class="mt-3 flex flex-wrap gap-2" x-data="{ filter: 'all' }">
                    @foreach ([['all', 'All Items'], ['merch', 'Merchandise Products'], ['digital', 'Digital Products']] as [$key, $label])
                        <button type="button"
                                @click="filter = '{{ $key }}'"
                                :class="filter === '{{ $key }}' ? 'bg-[#22302A] text-white border-transparent' : 'bg-white text-gray-600 border-gray-300 hover:border-gray-400 hover:text-gray-900'"
                                class="rounded-full border px-4 py-1.5 text-[11px] font-semibold transition">
                            {{ $label }}
                        </button>
                    @endforeach
                </div>

                {{-- Product grid --}}
                <div class="mt-5 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ([
                        ['name' => 'CCS Organization Shirt', 'date' => 'September 13, 2026', 'price' => '420.00'],
                        ['name' => 'CCS SC Sticker Set', 'date' => 'September 13, 2026', 'price' => '10.00'],
                    ] as $product)
                        <article class="overflow-hidden rounded-xl bg-white shadow-[0_5px_4px_-3px_rgba(0,0,0,0.35)] transition duration-200 hover:-translate-y-1 hover:shadow-[0_9px_6px_-4px_rgba(0,0,0,0.42)]">
                            {{-- IMAGE: product photo. --}}
                            <div class="aspect-square w-full overflow-hidden bg-[#E7E2D5]"></div>

                            <div class="p-4">
                                <h3 class="text-sm font-bold text-gray-900">{{ $product['name'] }}</h3>
                                <p class="mt-1 text-[11px] text-gray-500">Date Posted : {{ $product['date'] }}</p>

                                <div class="mt-3 flex items-center justify-between gap-3">
                                    <span class="text-sm font-extrabold text-gray-900">Php {{ $product['price'] }}</span>

                                    {{-- IMAGE: 5-star rating graphic container. --}}
                                    <span aria-hidden="true" class="h-4 w-20 shrink-0 rounded bg-[#E7E2D5]"></span>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>

            {{-- 5. SPECIALIZATION AND SERVICES BANNER --}}
            <section class="mt-10 overflow-hidden rounded-2xl shadow-[0_8px_5px_-5px_rgba(0,0,0,0.35)]">
                <div class="flex flex-col sm:flex-row">
                    {{-- Left: white text panel --}}
                    <div class="bg-white p-6 sm:w-1/2 sm:p-8">
                        <h2 class="text-[13px] font-extrabold uppercase tracking-[0.14em] text-gray-900">
                            Specialization and Services
                        </h2>

                        <ul class="mt-4 space-y-1.5 text-sm text-gray-700">
                            <li>Tech Support</li>
                            <li>Multimedia</li>
                            <li>Web Development</li>
                            <li>Graphic Design</li>
                            <li>Programming</li>
                        </ul>
                    </div>

                    {{-- IMAGE: thematic background graphic. --}}
                    <div class="min-h-[200px] bg-[#E7E2D5] sm:min-h-[260px] sm:w-1/2"></div>
                </div>
            </section>

        </div>
    </div>
</x-main-layout>
