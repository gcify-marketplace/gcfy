{{--
    Organizations directory page.
    Route: GET /organizations  ->  organization.index
--}}
<x-main-layout title="Organizations | GCfy">

    @php
        // Sample data. Later a controller can pass $sections with the same shape:
        // [['title' => '...', 'banner' => '...', 'accent' => '...', 'link' => '...', 'organizations' => [...]]]
        // Each organization is either a name string or ['name' => '...', 'logo' => 'images/...'].
        // Add 'href' => '...' to make its "View Products and Services" link point somewhere.
        // $banner / $accent / $link are full Tailwind classes so the Tailwind build can see them.
        $sections = [
            [
                'key' => 'cthm',
                'title' => 'COLLEGE OF HOSPITALITY AND TOURISM MANAGEMENT',
                'banner' => 'bg-gradient-to-r from-[#FF8FBE] via-[#FF4D97] to-[#E6007E]',
                'accent' => 'border-[#FF62A1]/40',
                'link' => 'text-[#B00062] hover:text-[#800047]',
                'watermark' => 'images/organization/CHTMDEPT.svg',
                'icon' => 'text-[#B00062] ring-[#B00062]/60',
                'organizations' => [
                    ['name' => 'JUNIOR ASSOCIATION OF HOSPITALITY MANAGEMENT STUDIES', 'logo' => 'images/organization/CTHM/jahms_logo.jpg', 'href' => route('organizations.show', 'jahms')],
                    ['name' => 'LEAGUE OF TOURISM STUDENTS OF THE PHILIPPINES', 'logo' => 'images/organization/CTHM/ltsp_logo.jpg'],
                    ['name' => 'COLLEGE OF HOSPITALITY AND TOURISM MANAGEMENT STUDENT COUNCIL', 'logo' => 'images/organization/CTHM/chtmsc_logo.jpg', 'href' => route('organizations.show', 'chtmsc')],
                ],
            ],
            [
                'key' => 'cba',
                'title' => 'COLLEGE OF BUSINESS AND ACCOUNTING',
                'banner' => 'bg-[#FFE414]',
                'accent' => 'border-[#E5B800]/50',
                'link' => 'text-[#8A6A00] hover:text-[#5C4600]',
                'watermark' => 'images/organization/CBADEPT.svg',
                'icon' => 'text-[#8A6A00] ring-[#8A6A00]/60',
                'organizations' => [
                    ['name' => 'COLLEGE OF BUSINESS AND ACCOUNTANCY STUDENT COUNCIL', 'logo' => 'images/organization/CBA/cbasc_logo.jpg', 'href' => route('organizations.show', 'cbasc')],
                    ['name' => 'Junior Finance Executives - Gordon College Chapter', 'logo' => 'images/organization/CBA/jfinex_logo.jpg'],
                    ['name' => 'JUNIOR PEOPLE MANAGEMENT ASSOCIATION OF THE PHILIPPINES', 'logo' => 'images/organization/CBA/jpmap_logo.jpg'],
                    ['name' => 'Gordon College Junior Marketing Association', 'logo' => 'images/organization/CBA/jma_logo.jpg'],
                    ['name' => 'GORDON COLLEGE Junior Philippine Institute of Accountants', 'logo' => 'images/organization/CBA/jpia_logo.jpg', 'href' => route('organizations.show', 'jpia')],
                    ['name' => 'PHILIPPINE SOCIETY OF CUSTOMS ADMINISTRATION STUDENTS', 'logo' => 'images/organization/CBA/pscas_logo.jpg'],
                ],
            ],
            [
                'key' => 'ccs',
                'title' => 'COLLEGE OF COMPUTER STUDIES',
                'banner' => 'bg-[#FF4501]',
                'accent' => 'border-[#FF4501]/40',
                'link' => 'text-[#C23300] hover:text-[#8A2400]',
                'watermark' => 'images/organization/CCSDEPT.svg',
                'icon' => 'text-[#C23300] ring-[#C23300]/60',
                'organizations' => [
                    ['name' => 'COLLEGE OF COMPUTER STUDIES STUDENT COUNCIL', 'logo' => 'images/organization/CCS/ccssc_logo.jpg', 'href' => route('organizations.show', 'ccssc')],
                    ['name' => 'GCCCS Empowered League of Information Technology Education Students', 'logo' => 'images/organization/CCS/elites_logo.jpg', 'href' => route('organizations.show', 'gcccs-elites')],
                    ['name' => 'GCCCS Society of Programming Enthusiasts in Computer Science', 'logo' => 'images/organization/CCS/specs_logo.png', 'href' => route('organizations.show', 'gcccs-specs')],
                    ['name' => 'GCCCS Innovative Multimedia Artists Guild of Empowered Students', 'logo' => 'images/organization/CCS/images_logo.jpg', 'href' => route('organizations.show', 'gcccs-images')],
                ],
            ],
            [
                'key' => 'cahs',
                'title' => 'COLLEGE OF ALLIED HEALTH STUDIES',
                'banner' => 'bg-[#B80104]',
                'accent' => 'border-[#B80104]/40',
                'link' => 'text-[#A00003] hover:text-[#6E0002]',
                'watermark' => 'images/organization/CAHSDEPT.svg',
                'icon' => 'text-[#A00003] ring-[#A00003]/60',
                'organizations' => [
                    ['name' => 'COLLEGE OF ALLIED HEALTH STUDIES STUDENT COUNCIL', 'logo' => 'images/organization/CAHS/cahssc_logo.jpg', 'href' => route('organizations.show', 'cahssc')],
                    ['name' => 'CAHS NURSING STUDENT ORGANIZATION', 'logo' => 'images/organization/CAHS/nso_lofo.jpg', 'href' => route('organizations.show', 'nso')],
                    ['name' => 'CAHS MIDWIFERY STUDENT ORGANIZATION', 'logo' => 'images/organization/CAHS/mso_logo.jpg'],
                ],
            ],
            [
                'key' => 'ceas',
                'title' => 'COLLEGE OF EDUCATION, ARTS AND SCIENCES',
                'banner' => 'bg-[#060AFF]',
                'accent' => 'border-[#1B2BFF]/35',
                'link' => 'text-[#1B2BFF] hover:text-[#0208A0]',
                'watermark' => 'images/organization/CEASDEPT.svg',
                'icon' => 'text-[#1B2BFF] ring-[#1B2BFF]/60',
                'organizations' => [
                    ['name' => 'COLLEGE OF EDUCATION, ARTS AND SCIENCES STUDENT COUNCIL', 'logo' => 'images/organization/CEAS/ceassc_logo.jpg', 'href' => route('organizations.show', 'ceassc')],
                    ['name' => 'GORDON COLLEGE COMMUNICATION SOCIETY', 'logo' => 'images/organization/CEAS/commsoc_logo.jpg', 'href' => route('organizations.show', 'commsoc')],
                    ['name' => 'Samahang mga Mag-aaral sa Araling Panlipunan', 'logo' => 'images/organization/CEAS/smap_logo.png'],
                    ['name' => 'GORDON COLLEGE SAMAHANG FILIPINO', 'logo' => 'images/organization/CEAS/samfil_logo.jpg'],
                    ["name" => "GORDON COLLEGE Arts & Culture Educators' Society", 'logo' => 'images/organization/CEAS/aces_logo.jpg'],
                    ["name" => "Gordon College Sports, Health, and Physical Educators' Society", 'logo' => 'images/organization/CEAS/shapes_logo.jpg'],
                    ['name' => 'Gordon College Guild of Educators for Young Minds', 'logo' => 'images/organization/CEAS/geym_logo.jpg'],
                    ['name' => 'League of English Language and Literature Students', 'logo' => 'images/organization/CEAS/lells_logo.jpg'],
                    ['name' => 'GORDON COLLEGE TRIBO NG MATH', 'logo' => 'images/organization/CEAS/tribongmath_logo.jpg'],
                    ['name' => 'GORDON COLLEGE INTERACTIVE ORGANIZATION OF NATURAL SCIENCES', 'logo' => 'images/organization/CEAS/ions_logo.jpg'],
                ],
            ],
            [
                'key' => 'other',
                'title' => 'GORDON COLLEGE OTHER ORGANIZATIONS',
                'banner' => 'bg-[#168600]',
                'accent' => 'border-[#0B5D34]/35',
                'link' => 'text-[#0B5D34] hover:text-[#083F24]',
                'watermark' => 'images/organization/GORDCO.svg',
                'icon' => 'text-[#0B5D34] ring-[#0B5D34]/60',
                'organizations' => [
                    ['name' => 'GORDON COLLEGE THE FOREFRONT', 'logo' => 'images/organization/OTHER GC/forefront_logo.jpeg', 'href' => route('organizations.show', 'forefront')],
                    ['name' => 'GORDON COLLEGE National Service Training Corps', 'logo' => 'images/organization/OTHER GC/nsrc_logo.jpg'],
                    ['name' => 'GORDON COLLEGE PEER SUPPORT GROUP', 'logo' => 'images/organization/OTHER GC/psg_logo.jpg'],
                    ['name' => 'Rotaract Club of Gordon College', 'logo' => 'images/organization/OTHER GC/rotaract_logo.jpg', 'href' => route('organizations.show', 'rotaract')],
                ],
            ],
        ];
    @endphp

    <div class="bg-[#F6F7F1]">
        <div class="mx-auto max-w-[1100px] px-4 py-6 sm:px-6 sm:py-8">

            {{-- Single full-width hero image --}}
            <x-organization.hero />

            {{-- One block per college/category --}}
            <div class="mt-8 space-y-10 sm:space-y-12">
                @foreach ($sections as $section)
                    <x-organization.section
                        :title="$section['title']"
                        :banner="$section['banner']"
                        :accent="$section['accent']"
                        :link="$section['link']"
                        :watermark="$section['watermark'] ?? null"
                        :icon="$section['icon'] ?? 'text-gray-900 ring-gray-900/40'"
                        :organizations="$section['organizations']"
                        :anchor="'dept-'.$section['key']"
                        :open="request('dept') === $section['key']"
                    />
                @endforeach
            </div>

        </div>
    </div>

    @push('scripts')
        @if (request()->filled('dept'))
            <script>
                // The link from the navbar passes ?dept=... and a #dept-... hash.
                // Repeating the scroll after load keeps the section clear of the
                // sticky header even when the browser restores a previous scroll.
                window.addEventListener('load', function () {
                    var section = document.getElementById(@json('dept-'.request('dept')));

                    if (section) {
                        section.scrollIntoView({ block: 'start' });
                    }
                });
            </script>
        @endif
    @endpush
</x-main-layout>
