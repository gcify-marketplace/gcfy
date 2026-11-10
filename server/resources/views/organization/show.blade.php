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
--}}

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
                           aria-current="{{ $tabSlug === $slug ? 'page' : 'false' }}"
                           class="whitespace-nowrap rounded-full px-4 py-2 text-[11px] font-bold uppercase tracking-wide transition-all duration-200 motion-reduce:transition-none motion-reduce:transform-none {{ $tabSlug === $slug ? 'bg-[#22302A] text-white shadow-sm' : 'border border-gray-300 bg-white text-gray-600 hover:border-gray-400 hover:text-gray-900' }}">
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
                <div x-data="reveal" :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-8'" class="rounded-2xl bg-white p-5 shadow-[0_10px_16px_-12px_rgba(0,0,0,0.45)] transition-all duration-700 ease-out motion-reduce:transition-none motion-reduce:transform-none sm:p-7">
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                        <h1 class="max-w-4xl text-[17px] font-extrabold uppercase leading-snug tracking-wide text-gray-900 sm:text-[22px]">
                            {{ $org['heading'] }}
                        </h1>

                        @can('manage-organizations')
                            <button
                                type="button"
                                x-data
                                @click="$dispatch('open-org-modal')"
                                class="inline-flex shrink-0 items-center gap-2 rounded-xl bg-brand px-4 py-2 text-sm font-bold text-white shadow-sm transition-all duration-200 motion-reduce:transition-none motion-reduce:transform-none hover:opacity-90 active:scale-95 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand focus-visible:ring-offset-2"
                            >
                                Customize
                            </button>
                        @endcan
                    </div>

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
                    @php
                        $eventsToShow = is_array($org['events'] ?? null) ? $org['events'] : [];
                        if (empty($eventsToShow)) {
                            $eventsToShow = [null, null, null];
                        }
                    @endphp
                    @foreach ($eventsToShow as $event)
                        <article x-data="reveal" data-reveal-delay="{{ $loop->index * 70 }}" :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-8'" class="overflow-hidden rounded-xl bg-white shadow-[0_5px_4px_-3px_rgba(0,0,0,0.35)] transition-all duration-700 ease-out motion-reduce:transition-none motion-reduce:transform-none hover:-translate-y-1 hover:shadow-[0_9px_6px_-4px_rgba(0,0,0,0.42)]">
                            {{-- IMAGE: event thumbnail. --}}
                            <div class="aspect-[16/10] w-full overflow-hidden bg-[#E7E2D5]">
                                @if (is_array($event) && ! empty($event['thumbnail']))
                                    <img src="{{ asset('storage/'.$event['thumbnail']) }}" alt="{{ $event['name'] ?? 'Event' }}" class="h-full w-full object-cover" />
                                @endif
                            </div>

                            <div class="p-4">
                                @if (is_array($event))
                                    <h3 class="text-sm font-bold uppercase text-gray-900">{{ $event['name'] ?? '' }}</h3>
                                    <p class="mt-1 text-xs leading-relaxed text-gray-500">
                                        {{ $event['description'] ?: 'Recap pending for this event.' }}
                                    </p>
                                @else
                                    <h3 class="text-sm font-bold uppercase text-gray-900">Event Title</h3>
                                    {{-- TODO(manual): per-event recap copy from the organization --}}
                                    <p class="mt-1 text-xs leading-relaxed text-gray-500">
                                        Recap pending for this event.
                                    </p>
                                @endif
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

    @can('manage-organizations')
    <div
        x-data="{
            open: {{ $errors->any() ? 'true' : 'false' }},
            preview: null,
            memberCount: {{ (int) old('member_count', preg_match('/\d+/', $org['members'] ?? '', $m) ? (int) $m[0] : 0) }},
            events: @js($orgEvents),
            locked: @js(array_fill(0, count($orgEvents), true)),
            handleFile(e) {
                const file = e.target.files[0];
                if (!file) return;
                const reader = new FileReader();
                reader.onload = (ev) => { this.preview = ev.target.result; };
                reader.readAsDataURL(file);
            },
            addEvent() {
                if (this.events.length >= 6) return;
                this.events.push({ id: this.events.length + 1, name: '', description: '', thumbnail: null });
                this.locked.push(false);
            },
            removeEvent(i) {
                this.events.splice(i, 1);
                this.locked.splice(i, 1);
            },
            handleEventFile(e, i) {
                const file = e.target.files[0];
                if (!file) return;
                const reader = new FileReader();
                reader.onload = (ev) => { this.events[i]._preview = ev.target.result; };
                reader.readAsDataURL(file);
            }
        }"
        x-on:open-org-modal.window="open = true"
        x-on:keydown.escape.window="open = false"
        x-effect="document.body.style.overflow = open ? 'hidden' : ''"
        x-cloak
    >
        <div
            x-show="open"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            @click="open = false"
            class="fixed inset-0 z-50 flex items-end sm:items-center justify-center bg-black/50 p-0 sm:p-6 motion-reduce:transition-none"
        >
            <div
                @click.stop
                x-trap.inert.noscroll="open"
                x-show="open"
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 scale-95"
                x-transition:enter-end="opacity-100 scale-100"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100 scale-100"
                x-transition:leave-end="opacity-0 scale-95"
                class="flex h-[100dvh] w-full flex-col overflow-hidden bg-white shadow-xl motion-reduce:transition-none rounded-t-2xl sm:h-auto sm:max-h-[92vh] sm:max-w-2xl sm:rounded-2xl"
            >
                <div class="flex-none flex items-center justify-between gap-3 border-b border-gray-100 bg-brand-light/40 px-5 py-4 sm:px-6">
                    <div>
                        <h2 class="text-lg font-extrabold uppercase tracking-wide text-gray-900">CUSTOMIZE ORGANIZATION</h2>
                        <p class="mt-1 text-sm text-gray-700">You can edit, modify or update the information for your organizations.</p>
                    </div>
                    <button type="button" @click="open = false" aria-label="Close" class="rounded-lg p-2 text-gray-500 transition hover:bg-white/60">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <form id="org-update-form" method="POST" action="{{ route('organizations.update', $slug) }}" enctype="multipart/form-data" class="flex-1 overflow-y-auto p-5 sm:p-6">
                    @csrf
                    @method('PUT')

                    @if ($errors->any())
                        <div class="mb-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                            Please fix the errors below.
                        </div>
                    @endif

                    <div class="mb-6">
                        <label class="mb-2 block text-sm font-bold text-gray-900">Cover Photos</label>
                        <div class="overflow-hidden rounded-2xl border border-dashed border-gray-300 bg-gray-50">
                            <template x-if="preview">
                                <img :src="preview" alt="Preview" class="h-48 w-full object-cover" />
                            </template>
                            <template x-if="!preview">
                                @if (!empty($org['cover_image']))
                                    <img src="{{ asset('storage/'.$org['cover_image']) }}" alt="Cover" class="h-48 w-full object-cover" />
                                @else
                                    <div class="flex h-48 items-center justify-center text-sm text-gray-400">No cover image</div>
                                @endif
                            </template>
                        </div>
                        <div class="mt-3">
                            <label class="inline-flex cursor-pointer items-center gap-2 rounded-xl border border-brand px-4 py-2 text-sm font-bold text-brand transition hover:bg-brand hover:text-white">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                                </svg>
                                Upload Photos
                                <input type="file" name="cover" accept="image/*" class="hidden" @change="handleFile($event)" />
                            </label>
                            @error('cover')
                                <p class="mt-1 text-xs font-semibold text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="org-name" class="mb-1 block text-sm font-bold text-gray-900">Organization Name <span class="text-red-500" aria-hidden="true">*</span></label>
                        <input id="org-name" name="name" type="text" value="{{ old('name', $org['tab']) }}" class="w-full rounded-xl border border-gray-300 px-4 py-2.5 text-sm outline-none transition focus:border-brand focus:ring-brand" />
                        @error('name')
                            <p class="mt-1 text-xs font-semibold text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="org-description" class="mb-1 block text-sm font-bold text-gray-900">Description</label>
                        <textarea id="org-description" name="description" rows="4" placeholder="Describe your Organization and what year it is established." class="w-full rounded-xl border border-gray-300 px-4 py-2.5 text-sm outline-none transition focus:border-brand focus:ring-brand">{{ old('description', $org['description']) }}</textarea>
                        @error('description')
                            <p class="mt-1 text-xs font-semibold text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="org-adviser" class="mb-1 block text-sm font-bold text-gray-900">Organization Adviser Name</label>
                        <input id="org-adviser" name="adviser" type="text" value="{{ old('adviser', $org['adviser']) }}" class="w-full rounded-xl border border-gray-300 px-4 py-2.5 text-sm outline-none transition focus:border-brand focus:ring-brand" />
                        @error('adviser')
                            <p class="mt-1 text-xs font-semibold text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="mb-1 block text-sm font-bold text-gray-900">Organization Member Number</label>
                        <div class="inline-flex items-center gap-2 rounded-xl border border-gray-300 px-3 py-2">
                            <button type="button" @click="memberCount = Math.max(0, memberCount - 1)" class="flex h-11 w-11 min-h-[44px] min-w-[44px] items-center justify-center rounded-lg bg-gray-100 text-gray-700 transition-all duration-200 motion-reduce:transition-none motion-reduce:transform-none hover:bg-gray-200 active:scale-95">-</button>
                            <input type="number" name="member_count" x-model.number="memberCount" min="0" max="9999" class="w-20 border-0 bg-transparent text-center text-sm font-bold text-gray-900 outline-none" />
                            <button type="button" @click="memberCount = Math.min(9999, memberCount + 1)" class="flex h-11 w-11 min-h-[44px] min-w-[44px] items-center justify-center rounded-lg bg-gray-100 text-gray-700 transition-all duration-200 motion-reduce:transition-none motion-reduce:transform-none hover:bg-gray-200 active:scale-95">+</button>
                        </div>
                        @error('member_count')
                            <p class="mt-1 text-xs font-semibold text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mt-6 border-t border-gray-100 pt-6">
                        <div class="mb-3 flex items-center justify-between">
                            <div>
                                <h3 class="text-sm font-extrabold uppercase tracking-wide text-gray-900">CUSTOMIZE ORG EVENTS</h3>
                                <p class="mt-1 text-xs text-gray-600">You can edit your highlight event for your organization.</p>
                            </div>
                            <button
                                type="button"
                                @click="addEvent()"
                                :disabled="events.length >= 6"
                                :title="events.length >= 6 ? 'Maximum of 6 events reached' : ''"
                                class="inline-flex items-center gap-1 rounded-xl bg-brand px-3 py-2 text-xs font-bold text-white shadow-sm transition-all duration-200 motion-reduce:transition-none motion-reduce:transform-none hover:opacity-90 active:scale-95 disabled:cursor-not-allowed disabled:opacity-50"
                            >
                                + Add Event
                            </button>
                        </div>

                        <div class="space-y-4">
                            <template x-for="(ev, i) in events" :key="i">
                                <div class="rounded-2xl border border-gray-200 bg-gray-50 p-4" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0">
                                    <input type="hidden" :name="'events[' + i + '][id]'" :value="ev.id" />
                                    <div class="flex flex-col gap-4 sm:flex-row">
                                        <div class="sm:w-40">
                                            <div class="overflow-hidden rounded-xl border border-dashed border-gray-300 bg-white">
                                                <template x-if="ev._preview">
                                                    <img :src="ev._preview" alt="Preview" class="h-28 w-full object-cover" />
                                                </template>
                                                <template x-if="!ev._preview && ev.thumbnail">
                                                    <img :src="'/storage/' + ev.thumbnail" alt="Thumbnail" class="h-28 w-full object-cover" />
                                                </template>
                                                <template x-if="!ev._preview && !ev.thumbnail">
                                                    <div class="flex h-28 items-center justify-center text-xs text-gray-400">No thumbnail</div>
                                                </template>
                                            </div>
                                            <label class="mt-2 inline-flex cursor-pointer items-center gap-1 rounded-lg border border-brand px-2 py-1 text-[11px] font-bold text-brand transition-all duration-200 motion-reduce:transition-none motion-reduce:transform-none hover:bg-brand hover:text-white active:scale-95">
                                                Upload
                                                <input type="file" :name="'events[' + i + '][thumbnail]'" accept="image/*" class="hidden" @change="handleEventFile($event, i)" />
                                            </label>
                                            <p class="mt-1 text-[10px] text-gray-500">Upload your thumbnail. JPG/PNG/WEBP, max 2MB.</p>
                                        </div>

                                        <div class="flex-1 space-y-3">
                                            <div>
                                                <label class="mb-1 block text-xs font-bold text-gray-900">Event Name</label>
                                                <input type="text" :name="'events[' + i + '][name]'" x-model="ev.name" :readonly="locked[i]" class="w-full rounded-xl border border-gray-300 px-3 py-2 text-sm outline-none transition focus:border-brand focus:ring-brand" :class="locked[i] ? 'bg-gray-100 text-gray-600' : ''" />
                                            </div>
                                            <div>
                                                <label class="mb-1 block text-xs font-bold text-gray-900">Event Description</label>
                                                <textarea :name="'events[' + i + '][description]'" x-model="ev.description" :readonly="locked[i]" rows="3" class="w-full rounded-xl border border-gray-300 px-3 py-2 text-sm outline-none transition focus:border-brand focus:ring-brand" :class="locked[i] ? 'bg-gray-100 text-gray-600' : ''"></textarea>
                                            </div>
                                            <div class="flex justify-end gap-2">
                                                <button type="button" @click="locked[i] = false" class="rounded-lg bg-gray-200 px-3 py-1.5 text-xs font-bold text-gray-700 transition-all duration-200 motion-reduce:transition-none motion-reduce:transform-none hover:bg-gray-300 active:scale-95">Edit</button>
                                                <button type="button" @click="locked[i] = true" class="rounded-lg bg-blue-600 px-3 py-1.5 text-xs font-bold text-white transition-all duration-200 motion-reduce:transition-none motion-reduce:transform-none hover:bg-blue-700 active:scale-95">Confirm</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>

                      <div class="sticky bottom-0 -mx-5 mt-6 flex justify-end border-t border-gray-100 bg-white/95 px-5 pt-4 pb-[env(safe-area-inset-bottom)] backdrop-blur sm:-mx-6 sm:px-6">
                        <button type="submit" class="inline-flex items-center justify-center rounded-xl bg-blue-600 px-6 py-3 text-sm font-bold text-white shadow-sm transition-all duration-200 motion-reduce:transition-none motion-reduce:transform-none hover:bg-blue-700 active:scale-95 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2">
                            Confirm Update
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endcan

</x-main-layout>

