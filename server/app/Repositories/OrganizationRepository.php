<?php

namespace App\Repositories;

// TODO(backend): replace this implementation with Eloquent models.

use Illuminate\Support\Facades\Storage;

class OrganizationRepository
{
    private const STORAGE_PATH = 'organizations.json';

    public static function collegeServices(): array
    {
        return self::COLLEGE_SERVICES;
    }

    private const COLLEGE_SERVICES = [
        'CTHM' => ['Event Management', 'Hospitality Operations', 'Tourism Promotion', 'Culinary Arts', 'Guest Service'],
        'CBA' => ['Financial Literacy', 'Business Planning', 'Accounting Review', 'Marketing Campaigns', 'Entrepreneurship'],
        'CCS' => ['Tech Support', 'Multimedia', 'Web Development', 'Graphic Design', 'Programming'],
        'CAHS' => ['Community Health Outreach', 'First Aid Training', 'Nursing Skills', 'Maternal Care', 'Health Education'],
        'CEAS' => ['Communication Skills', 'Literary Arts', 'Sports and Wellness', 'Cultural Performances', 'Tutorial Sessions'],
        'OTHER' => ['Leadership Training', 'Community Service', 'Civic Engagement', 'Peer Counseling', 'Values Formation'],
    ];

    public function all(): array
    {
        return $this->load();
    }

    public function findBySlug(string $slug): ?array
    {
        $data = $this->load();

        return $data[$slug] ?? null;
    }

    public function update(string $slug, array $data): void
    {
        $all = $this->load();

        if (isset($all[$slug])) {
            $all[$slug] = array_merge($all[$slug], $data);
            $this->persist($all);
        }
    }

    public function saveEvents(string $slug, array $events): void
    {
        $all = $this->load();

        if (isset($all[$slug])) {
            $all[$slug]['events'] = $events;
            $this->persist($all);
        }
    }

    private function load(): array
    {
        if (! Storage::exists(self::STORAGE_PATH)) {
            $this->persist($this->seed());
        }

        $raw = Storage::get(self::STORAGE_PATH);
        $data = json_decode($raw, true) ?: [];

        // Apply placeholder fallbacks.
        foreach ($data as $slug => $item) {
            $data[$slug] = array_merge([
                'adviser' => 'Organization Adviser: To be announced',
                'members' => 'Members : To be updated',
                'events' => [($item['tab'] ?? $slug).' General Assembly 2026', ($item['tab'] ?? $slug).' Week 2026'],
                'products' => [
                    ['name' => ($item['tab'] ?? $slug).' Organization Shirt', 'date' => 'September 13, 2026', 'price' => '420.00'],
                    ['name' => ($item['tab'] ?? $slug).' Sticker Set', 'date' => 'September 13, 2026', 'price' => '60.00'],
                ],
                'services' => self::COLLEGE_SERVICES[$item['college'] ?? 'OTHER'] ?? [],
            ], $item);
        }

        return $data;
    }

    private function persist(array $data): void
    {
        Storage::put(self::STORAGE_PATH, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
    }

    private function seed(): array
    {
        return [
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
            'jma' => [
                'college' => 'CBA',
                'tab' => 'GC - JMA',
                'heading' => 'GORDON COLLEGE JUNIOR MARKETING ASSOCIATION',
                'description' => 'The Gordon College Junior Marketing Association develops progressive marketing professionals through brand strategy and market research.',
            ],
            'jfinex' => [
                'college' => 'CBA',
                'tab' => 'JFINEX',
                'heading' => 'JUNIOR FINANCE EXECUTIVES - GORDON COLLEGE CHAPTER',
                'description' => 'The Junior Finance Executives advances corporate financial planning, investment literacy, and banking principles.',
            ],
            'jpmap' => [
                'college' => 'CBA',
                'tab' => 'JPMAP',
                'heading' => 'JUNIOR PEOPLE MANAGEMENT ASSOCIATION OF THE PHILIPPINES',
                'description' => 'The Junior People Management Association of the Philippines empowers future HR leaders through organizational development.',
            ],
            'pscas' => [
                'college' => 'CBA',
                'tab' => 'PSCAS',
                'heading' => 'PHILIPPINE SOCIETY OF CUSTOMS ADMINISTRATION STUDENTS',
                'description' => 'The Philippine Society of Customs Administration Students fosters excellence in tariff laws, international trade, and customs brokerage.',
            ],
            'msc' => [
                'college' => 'CAHS',
                'tab' => 'MSC',
                'heading' => 'MIDWIFERY STUDENT COUNCIL',
                'description' => 'The Midwifery Student Council upholds maternal healthcare standards, clinical skills excellence, and community obstetrical outreach.',
            ],
            'nsc' => [
                'college' => 'CAHS',
                'tab' => 'NSC',
                'heading' => 'NURSING STUDENT COUNCIL',
                'description' => 'The Nursing Student Council promotes compassionate clinical care, patient safety, and medical missions.',
            ],
            'geym' => [
                'college' => 'CEAS',
                'tab' => 'GEYM',
                'heading' => 'GUILD OF EDUCATORS FOR YOUNG MINDS',
                'description' => 'The Guild of Educators for Young Minds pioneers early childhood and elementary pedagogy, child psychology, and progressive teaching methods.',
            ],
            'tm' => [
                'college' => 'CEAS',
                'tab' => 'Tribo ng Math',
                'heading' => 'GORDON COLLEGE TRIBO NG MATH',
                'description' => 'The Gordon College Tribo ng Math promotes mathematical inquiry, logic puzzles, pedagogical numeracy, and math olympiads.',
            ],
            'lells' => [
                'college' => 'CEAS',
                'tab' => 'LELLS',
                'heading' => 'LEAGUE OF ENGLISH LANGUAGE AND LITERATURE STUDENTS',
                'description' => 'The League of English Language and Literature Students enriches linguistic competency, literary criticism, and creative writing.',
            ],
            'smap' => [
                'college' => 'CEAS',
                'tab' => 'SMAP',
                'heading' => 'SAMAHAN NG MGA MAG-AARAL SA ARALING PANLIPUNAN',
                'description' => 'The Samahan ng mga Mag-aaral sa Araling Panlipunan promotes historical consciousness, civic responsibility, and social science instruction.',
            ],
            'ions' => [
                'college' => 'CEAS',
                'tab' => 'IONS',
                'heading' => 'INTERACTIVE ORGANIZATION OF NATURAL SCIENCES',
                'description' => 'The Interactive Organization of Natural Sciences advances research, scientific inquiry, biology, and chemistry education.',
            ],
            'ltsp' => [
                'college' => 'CTHM',
                'tab' => 'LTSP',
                'heading' => 'LEAGUE OF TOURISM STUDENTS OF THE PHILIPPINES',
                'description' => 'The League of Tourism Students of the Philippines champions sustainable tourism, tour guiding, and travel management.',
            ],
            'ssc' => [
                'college' => 'OTHER',
                'tab' => 'SSC',
                'heading' => 'GORDON COLLEGE SUPREME STUDENT COUNCIL',
                'description' => 'The Supreme Student Council is the highest governing student body of Gordon College representing all academic disciplines.',
            ],
            'samfil' => [
                'college' => 'OTHER',
                'tab' => 'Samahang Filipino',
                'heading' => 'GORDON COLLEGE SAMAHANG FILIPINO',
                'description' => 'The Gordon College Samahang Filipino is a college-wide cultural and literary society dedicated to Filipino language and heritage.',
            ],
            'adepts' => [
                'college' => 'OTHER',
                'tab' => 'GC ADEPTS',
                'heading' => 'ART DISCIPLINE AND EFFERVESCENT P.E. TRUSTED STUDENTS',
                'description' => 'The GC ADEPTS is dedicated to physical wellness, sportsmanship, performing arts, and wellness education across the campus.',
            ],
        ];
    }
}
