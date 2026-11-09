{{--
    Organization profile + storefront (one view for every department).

    One view serves every organization that has a page. The route passes {slug}
    (e.g. /organizations/ccssc) and the $organizations array below supplies that
    page's content. The tab bar shows only the other organizations of the same
    college, and the college dropdown links to that college's first page.

    Layout is identical for every organization: the only difference is the data.
    To add another organization, add an entry to $organizations and link to
    route('organizations.show', 'your-slug') from the directory page.

    Asset containers are intentionally empty <div>s. To use real artwork:
      - Banner/event/product: put <img src="..." class="h-full w-full object-cover"> inside,
        or add a background-image inline style to the div.
      - Each container is marked with an IMAGE comment.

    Route: GET /organizations/{slug} -> organization.show
--}}
@php
    // Placeholder services for organizations that do not define their own.
    // An organization can override this with its own 'services' array.
    $collegeServices = [
        'CTHM' => ['Event Management', 'Hospitality Operations', 'Tourism Promotion', 'Culinary Arts', 'Guest Service'],
        'CBA' => ['Financial Literacy', 'Business Planning', 'Accounting Review', 'Marketing Campaigns', 'Entrepreneurship'],
        'CCS' => ['Tech Support', 'Multimedia', 'Web Development', 'Graphic Design', 'Programming'],
        'CAHS' => ['Community Health Outreach', 'First Aid Training', 'Nursing Skills', 'Maternal Care', 'Health Education'],
        'CEAS' => ['Communication Skills', 'Literary Arts', 'Sports and Wellness', 'Cultural Performances', 'Tutorial Sessions'],
        'OTHER' => ['Leadership Training', 'Community Service', 'Civic Engagement', 'Peer Counseling', 'Values Formation'],
    ];

    // Sample content only -- replace with the organizations' real details.
    // 'college' groups the tab bar and the college dropdown: organizations with
    // the same college value appear as tabs on each other's page.
    $organizations = [
        // ── COLLEGE OF COMPUTER STUDIES ──
        'ccssc' => [
            'college' => 'CCS',
            'tab' => 'GCCCS Student Council',
            'heading' => 'GORDON COLLEGE - COLLEGE OF COMPUTER STUDIES STUDENT COUNCIL',
            'description' => 'Founded in 2013, Gordon College CCS Student Council is a recognized Student Society on Information Technology, Computer Science and Entertainment and Multimedia Computing.',
            'adviser' => "Organization Adviser: Ma'am Marielle",
            'members' => 'Members : 9 Officers & 50 Committee Member',
            'events' => ['Apertura 2026', 'Siklab 2026', 'Phoenix Olympiad'],
            'products' => [
                ['name' => 'CCS Organization Shirt', 'date' => 'September 13, 2026', 'price' => '420.00'],
                ['name' => 'CCS SC Sticker Set', 'date' => 'September 13, 2026', 'price' => '10.00'],
            ],
            'services' => ['Tech Support', 'Multimedia', 'Web Development', 'Graphic Design', 'Programming'],
        ],
        'gcccs-elites' => [
            'college' => 'CCS',
            'tab' => 'GCCCS Elites',
            'heading' => 'GORDON COLLEGE - GCCCS EMPOWERED LEAGUE OF INFORMATION TECHNOLOGY EDUCATION STUDENTS',
            'description' => 'The GCCCS Empowered League of Information Technology Education Students supports BS Information Technology students through skills training, technology seminars, and student competitions.',
            'adviser' => 'Organization Adviser: To be announced',
            'members' => 'Members : To be updated',
            'events' => ['IT Week 2026', 'Elites Tech Bootcamp', 'Hackfest 2026'],
            'products' => [
                ['name' => 'Elites Organization Shirt', 'date' => 'September 13, 2026', 'price' => '420.00'],
                ['name' => 'Elites Lanyard and Sticker Set', 'date' => 'September 13, 2026', 'price' => '120.00'],
            ],
            'services' => ['Tech Literacy', 'Seminars and Workshops', 'Programming Basics', 'Competitive Events', 'Community Outreach'],
        ],
        'gcccs-specs' => [
            'college' => 'CCS',
            'tab' => 'GCCCS Specs',
            'heading' => 'GORDON COLLEGE - GCCCS SOCIETY OF PROGRAMMING ENTHUSIASTS IN COMPUTER SCIENCE',
            'description' => 'The GCCCS Society of Programming Enthusiasts in Computer Science brings together Computer Science students through coding workshops, algorithm practice, and programming competitions.',
            'adviser' => 'Organization Adviser: To be announced',
            'members' => 'Members : To be updated',
            'events' => ['Code Sprint 2026', 'Specs Programming Workshop', 'Algorithm Challenge 2026'],
            'products' => [
                ['name' => 'Specs Organization Shirt', 'date' => 'September 13, 2026', 'price' => '420.00'],
                ['name' => 'Specs Sticker Pack', 'date' => 'September 13, 2026', 'price' => '60.00'],
            ],
            'services' => ['Programming', 'Algorithms and Data Structures', 'Competitive Programming', 'Software Development', 'Peer Coding Sessions'],
        ],
        'gcccs-images' => [
            'college' => 'CCS',
            'tab' => 'GCCCS Images',
            'heading' => 'GORDON COLLEGE - GCCCS INNOVATIVE MULTIMEDIA ARTISTS GUILD OF EMPOWERED STUDENTS',
            'description' => 'The GCCCS Innovative Multimedia Artists Guild of Empowered Students supports Entertainment and Multimedia Computing students in graphic design, video production, animation, and digital art.',
            'adviser' => 'Organization Adviser: To be announced',
            'members' => 'Members : To be updated',
            'events' => ['Pixel Exhibit 2026', 'Multimedia Workshop', 'Creative Jam 2026'],
            'products' => [
                ['name' => 'Images Organization Shirt', 'date' => 'September 13, 2026', 'price' => '420.00'],
                ['name' => 'Images Art Print Set', 'date' => 'September 13, 2026', 'price' => '250.00'],
            ],
            'services' => ['Graphic Design', 'Video Editing', 'Animation', 'Photography', 'Digital Illustration'],
        ],

        // ── COLLEGE OF HOSPITALITY AND TOURISM MANAGEMENT ──
        'jahms' => [
            'college' => 'CTHM',
            'tab' => 'JAHMS',
            'heading' => 'JUNIOR ASSOCIATION OF HOSPITALITY MANAGEMENT STUDIES',
            'description' => 'The Junior Association of Hospitality Management Studies represents Hospitality Management students through culinary, service, and tourism-related activities.',
        ],
        'chtmsc' => [
            'college' => 'CTHM',
            'tab' => 'CHTMSC',
            'heading' => 'COLLEGE OF HOSPITALITY AND TOURISM MANAGEMENT STUDENT COUNCIL',
            'description' => 'The College of Hospitality and Tourism Management Student Council is the student government of the college and coordinates its student programs.',
        ],

        // ── COLLEGE OF BUSINESS AND ACCOUNTING ──
        'cbasc' => [
            'college' => 'CBA',
            'tab' => 'CBASC',
            'heading' => 'COLLEGE OF BUSINESS AND ACCOUNTANCY STUDENT COUNCIL',
            'description' => 'The College of Business and Accountancy Student Council is the student government of the college and leads its student programs and activities.',
        ],
        'jpia' => [
            'college' => 'CBA',
            'tab' => 'JPIA',
            'heading' => 'GORDON COLLEGE Junior Philippine Institute of Accountants',
            'description' => 'The Gordon College Junior Philippine Institute of Accountants supports accountancy students through review sessions and professional development.',
        ],

        // ── COLLEGE OF ALLIED HEALTH STUDIES ──
        'cahssc' => [
            'college' => 'CAHS',
            'tab' => 'CAHSSC',
            'heading' => 'COLLEGE OF ALLIED HEALTH STUDIES STUDENT COUNCIL',
            'description' => 'The College of Allied Health Studies Student Council is the student government of the college and organizes its health-related student activities.',
        ],
        'nso' => [
            'college' => 'CAHS',
            'tab' => 'NSO',
            'heading' => 'CAHS NURSING STUDENT ORGANIZATION',
            'description' => 'The CAHS Nursing Student Organization supports nursing students through skills training, community health activities, and peer review.',
        ],

        // ── COLLEGE OF EDUCATION, ARTS AND SCIENCES ──
        'ceassc' => [
            'college' => 'CEAS',
            'tab' => 'CEASSC',
            'heading' => 'COLLEGE OF EDUCATION, ARTS AND SCIENCES STUDENT COUNCIL',
            'description' => 'The College of Education, Arts and Sciences Student Council is the student government of the college and leads its student activities.',
        ],
        'commsoc' => [
            'college' => 'CEAS',
            'tab' => 'COMMSOC',
            'heading' => 'GORDON COLLEGE COMMUNICATION SOCIETY',
            'description' => 'The Gordon College Communication Society develops communication students through media production, writing workshops, and public speaking.',
        ],

        // ── GORDON COLLEGE OTHER ORGANIZATIONS ──
        'forefront' => [
            'college' => 'OTHER',
            'tab' => 'The Forefront',
            'heading' => 'GORDON COLLEGE THE FOREFRONT',
            'description' => 'The Gordon College Forefront is the official student publication of Gordon College, delivering news and features to the student body.',
        ],
        'rotaract' => [
            'college' => 'OTHER',
            'tab' => 'Rotaract',
            'heading' => 'Rotaract Club of Gordon College',
            'description' => 'The Rotaract Club of Gordon College is a youth service organization focused on community service and leadership development.',
        ],
    ];

    // Fill in placeholder details for organizations that do not define their own.
    // The += operator adds only missing keys, so an organization's own content wins.
    foreach ($organizations as $orgSlug => $item) {
        $organizations[$orgSlug] += [
            'adviser' => 'Organization Adviser: To be announced',
            'members' => 'Members : To be updated',
            'events' => [$item['tab'].' General Assembly 2026', $item['tab'].' Week 2026'],
            'products' => [
                ['name' => $item['tab'].' Organization Shirt', 'date' => 'September 13, 2026', 'price' => '420.00'],
                ['name' => $item['tab'].' Sticker Set', 'date' => 'September 13, 2026', 'price' => '60.00'],
            ],
            'services' => $collegeServices[$item['college']] ?? [],
        ];
    }

    // 404 for any slug that has no entry above.
    $org = $organizations[$slug] ?? abort(404);

    // Short labels for the college dropdown.
    $collegeLabels = [
        'CTHM' => 'CTHM',
        'CBA' => 'CBA',
        'CCS' => 'CCS',
        'CAHS' => 'CAHS',
        'CEAS' => 'CEAS',
        'OTHER' => 'OTHER GC',
    ];

    // First organization of each college, so each dropdown item opens a real page.
    $collegeFirstSlug = [];
    foreach ($organizations as $orgSlug => $item) {
        $collegeFirstSlug[$item['college']] ??= $orgSlug;
    }

    // Tab bar shows only the organizations of this page's college.
    // array_map keeps the slugs as keys.
    $tabs = array_map(fn ($item) => $item['tab'], array_filter($organizations, fn ($item) => $item['college'] === $org['college']));
@endphp

<x-main-layout :title="$org['tab'].' | GCfy'">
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
                        <span>{{ $collegeLabels[$org['college']] }}</span>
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
                        @foreach ($collegeLabels as $collegeKey => $collegeLabel)
                            <a href="{{ route('organizations.show', $collegeFirstSlug[$collegeKey]) }}"
                               class="block px-4 py-2 text-sm {{ $collegeKey === $org['college'] ? 'bg-brand/10 font-semibold text-brand' : 'text-gray-700 hover:bg-gray-50' }}">
                                {{ $collegeLabel }}
                            </a>
                        @endforeach
                        <a href="{{ route('organizations.index') }}"
                           class="mt-1 block border-t border-gray-100 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">
                            View all organizations
                        </a>
                    </div>
                </div>

                {{-- Organization tabs --}}
                <nav aria-label="Organizations in {{ $collegeLabels[$org['college']] }}" class="flex flex-1 items-center gap-2 overflow-x-auto pb-1 sm:pb-0">
                    @foreach ($tabs as $tabSlug => $tabLabel)
                        <a href="{{ route('organizations.show', $tabSlug) }}"
                           @if ($tabSlug === $slug) aria-current="page" @endif
                           class="whitespace-nowrap rounded-full px-4 py-2 text-[11px] font-bold uppercase tracking-wide transition {{ $tabSlug === $slug ? 'bg-[#22302A] text-white shadow-sm' : 'border border-gray-300 bg-white text-gray-600 hover:border-gray-400 hover:text-gray-900' }}">
                            {{ $tabLabel }}
                        </a>
                    @endforeach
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
                        {{ $org['heading'] }}
                    </h1>

                    <p class="mt-3 max-w-4xl text-sm leading-relaxed text-gray-600">
                        {{ $org['description'] }}
                    </p>

                    <div class="mt-5 flex flex-col gap-2 border-t border-gray-100 pt-4 text-[10px] font-semibold uppercase tracking-[0.08em] text-gray-600 sm:flex-row sm:items-center sm:justify-between sm:text-[11px]">
                        <span>{{ $org['adviser'] }}</span>
                        <span>{{ $org['members'] }}</span>
                    </div>
                </div>
            </div>

            {{-- 3. EVENTS AND ACTIVITIES --}}
            <section class="mt-10">
                <h2 class="text-[13px] font-extrabold uppercase tracking-[0.14em] text-gray-900 sm:text-sm">
                    Event and Activities Launched:
                </h2>

                <div class="mt-4 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($org['events'] as $event)
                        <article class="overflow-hidden rounded-xl bg-white shadow-[0_5px_4px_-3px_rgba(0,0,0,0.35)] transition duration-200 hover:-translate-y-1 hover:shadow-[0_9px_6px_-4px_rgba(0,0,0,0.42)]">
                            {{-- IMAGE: event thumbnail. --}}
                            <div class="aspect-[16/10] w-full overflow-hidden bg-[#E7E2D5]"></div>

                            <div class="p-4">
                                <h3 class="text-sm font-bold uppercase text-gray-900">{{ $event }}</h3>
                                {{-- TODO(manual): per-event recap copy from the organization --}}
                                <p class="mt-1 text-xs leading-relaxed text-gray-500">
                                    Recap pending for this event.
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
                                class="shrink-0 rounded-lg bg-brand px-5 py-2 text-sm font-semibold text-white transition hover:opacity-90">
                            Search
                        </button>
                    </form>

                    <div class="self-start rounded-lg border border-gray-300 bg-white px-3 py-2 text-[11px] font-medium text-gray-600 lg:self-auto">
                        Total Products : {{ count($org['products']) }} items / services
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
                    @foreach ($org['products'] as $product)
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
                            @foreach ($org['services'] as $service)
                                <li>{{ $service }}</li>
                            @endforeach
                        </ul>
                    </div>

                    {{-- IMAGE: thematic background graphic. --}}
                    <div class="min-h-[200px] bg-[#E7E2D5] sm:min-h-[260px] sm:w-1/2"></div>
                </div>
            </section>

        </div>
    </div>
</x-main-layout>
