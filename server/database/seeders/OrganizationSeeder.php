<?php

namespace Database\Seeders;

use App\Models\CollegeService;
use App\Models\Organization;
use App\Models\OrganizationEvent;
use Illuminate\Database\Seeder;

class OrganizationSeeder extends Seeder
{
    public function run(): void
    {
        $organizations = [
            // College of Computer Studies (CCS - 1)
            [
                'organization_id' => 1, 'college_id' => 1, 'store_id' => 1, 'slug' => 'ccssc', 'short_name' => 'CCSSC',
                'full_name' => 'College of Computer Studies Student Council',
                'description' => 'Official student council representing CCS students across IT, CS, and EMC programs.',
                'adviser_name' => 'Prof. Alan Turing', 'members_note' => 'Open to all BSIT, BSCS, and BSEMC students',
            ],
            [
                'organization_id' => 2, 'college_id' => 1, 'store_id' => null, 'slug' => 'gcccs-elites', 'short_name' => 'ELITES',
                'full_name' => 'Empowered League of Information Technology Education Students',
                'description' => 'Academic organization advancing technical competence, networking, and IT education.',
                'adviser_name' => 'Prof. Dennis Ritchie', 'members_note' => 'Open to all BSIT students',
            ],
            [
                'organization_id' => 3, 'college_id' => 1, 'store_id' => null, 'slug' => 'gcccs-images', 'short_name' => 'IMAGES',
                'full_name' => 'Innovative Multimedia Artists Guild of Empowered Students',
                'description' => 'Guild of creative developers focusing on game development, animation, and digital art.',
                'adviser_name' => 'Prof. Shigeru Miyamoto', 'members_note' => 'Open to all BSEMC students',
            ],
            [
                'organization_id' => 4, 'college_id' => 1, 'store_id' => null, 'slug' => 'gcccs-specs', 'short_name' => 'SPECS',
                'full_name' => 'Society of Programming Enthusiasts in Computer Science',
                'description' => 'Programming society specializing in algorithms, data structures, and competitive coding.',
                'adviser_name' => 'Prof. Ada Lovelace', 'members_note' => 'Open to all BSCS students',
            ],

            // College of Business and Accountancy (CBA - 2)
            [
                'organization_id' => 5, 'college_id' => 2, 'store_id' => 2, 'slug' => 'cbasc', 'short_name' => 'CBASC',
                'full_name' => 'College of Business and Accountancy Student Council',
                'description' => 'Student council leading academic excellence and professional readiness in business and accounting.',
                'adviser_name' => 'Prof. Philip Kotler', 'members_note' => 'All CBA students',
            ],
            [
                'organization_id' => 6, 'college_id' => 2, 'store_id' => null, 'slug' => 'jma', 'short_name' => 'GC - JMA',
                'full_name' => 'GC – Junior Marketing Association',
                'description' => 'Developing progressive marketing professionals through brand strategy and market research.',
                'adviser_name' => 'Prof. David Aaker', 'members_note' => 'Open to Marketing majors',
            ],
            [
                'organization_id' => 7, 'college_id' => 2, 'store_id' => null, 'slug' => 'jfinex', 'short_name' => 'JFINEX',
                'full_name' => 'Junior Finance Executives – GC Chapter',
                'description' => 'Advancing corporate financial planning, investment literacy, and banking principles.',
                'adviser_name' => 'Prof. Benjamin Graham', 'members_note' => 'Open to Financial Management majors',
            ],
            [
                'organization_id' => 8, 'college_id' => 2, 'store_id' => null, 'slug' => 'jpmap', 'short_name' => 'JPMAP',
                'full_name' => 'Junior People Management Association of the Philippines – GC Chapter',
                'description' => 'Empowering future HR leaders through organizational development and talent acquisition seminars.',
                'adviser_name' => 'Prof. Peter Drucker', 'members_note' => 'Open to Human Resource Management majors',
            ],
            [
                'organization_id' => 9, 'college_id' => 2, 'store_id' => null, 'slug' => 'jpia', 'short_name' => 'JPIA',
                'full_name' => 'Junior Philippine Institute of Accountants – GC Chapter',
                'description' => 'Professional student affiliate upholding accounting standards and CPA licensure readiness.',
                'adviser_name' => 'Prof. Luca Pacioli', 'members_note' => 'Open to BS Accountancy majors',
            ],
            [
                'organization_id' => 10, 'college_id' => 2, 'store_id' => null, 'slug' => 'pscas', 'short_name' => 'PSCAS',
                'full_name' => 'Philippine Society of Customs Administration Students – GC Chapter',
                'description' => 'Fostering excellence in tariff laws, international trade, and customs brokerage.',
                'adviser_name' => 'Atty. Victor Ramos', 'members_note' => 'Open to BS Customs Administration majors',
            ],

            // College of Allied Health Studies (CAHS - 3)
            [
                'organization_id' => 11, 'college_id' => 3, 'store_id' => null, 'slug' => 'msc', 'short_name' => 'MSC',
                'full_name' => 'Midwifery Student Council',
                'description' => 'Upholding maternal healthcare standards, clinical skills excellence, and community obstetrical outreach.',
                'adviser_name' => 'Prof. Teresa Morales, RM', 'members_note' => 'Open to BS Midwifery majors',
            ],
            [
                'organization_id' => 12, 'college_id' => 3, 'store_id' => null, 'slug' => 'nsc', 'short_name' => 'NSC',
                'full_name' => 'Nursing Student Council',
                'description' => 'Promoting compassionate clinical care, patient safety, medical missions, and nursing licensure readiness.',
                'adviser_name' => 'Prof. Florence Nightingale, RN', 'members_note' => 'Open to BS Nursing majors',
            ],
            [
                'organization_id' => 13, 'college_id' => 3, 'store_id' => null, 'slug' => 'cahssc', 'short_name' => 'CAHSSC',
                'full_name' => 'College of Allied Health Studies Student Council',
                'description' => 'Governing student council unifying nursing, midwifery, and medical health student programs.',
                'adviser_name' => 'Dr. Manuel Roxas, MD', 'members_note' => 'All CAHS healthcare majors',
            ],

            // College of Education, Arts and Sciences (CEAS - 4)
            [
                'organization_id' => 14, 'college_id' => 4, 'store_id' => null, 'slug' => 'ceassc', 'short_name' => 'CEASSC',
                'full_name' => 'College of Education, Arts and Sciences Student Council',
                'description' => 'Student council uniting future educators, scientists, communicators, and liberal arts scholars.',
                'adviser_name' => 'Dr. Maria Ramos', 'members_note' => 'All CEAS majors',
            ],
            [
                'organization_id' => 15, 'college_id' => 4, 'store_id' => null, 'slug' => 'geym', 'short_name' => 'GEYM',
                'full_name' => 'Guild of Educators for Young Minds',
                'description' => 'Pioneering early childhood and elementary pedagogy, child psychology, and progressive teaching methods.',
                'adviser_name' => 'Prof. Jean Piaget', 'members_note' => 'Open to Early Childhood and Elementary Education majors',
            ],
            [
                'organization_id' => 16, 'college_id' => 4, 'store_id' => null, 'slug' => 'tm', 'short_name' => 'TM',
                'full_name' => 'Gordon College Tribo ng Math',
                'description' => 'Promoting mathematical inquiry, logic puzzles, pedagogical numeracy, and math olympiads.',
                'adviser_name' => 'Prof. Euclid Tan', 'members_note' => 'Open to BSEd Mathematics majors',
            ],
            [
                'organization_id' => 17, 'college_id' => 4, 'store_id' => null, 'slug' => 'lells', 'short_name' => 'LELLS',
                'full_name' => 'League of English Language and Literature Students',
                'description' => 'Enriching linguistic competency, classic and contemporary literary criticism, and creative writing.',
                'adviser_name' => 'Prof. William Shakespeare', 'members_note' => 'Open to BSEd English majors',
            ],
            [
                'organization_id' => 18, 'college_id' => 4, 'store_id' => null, 'slug' => 'smap', 'short_name' => 'SMAP',
                'full_name' => 'Samahan ng mga Mag-aaral sa Araling Panlipunan',
                'description' => 'Promoting historical consciousness, civic responsibility, sociology, and social science instruction.',
                'adviser_name' => 'Prof. Jose Rizal', 'members_note' => 'Open to BSEd Social Studies majors',
            ],
            [
                'organization_id' => 19, 'college_id' => 4, 'store_id' => null, 'slug' => 'ions', 'short_name' => 'IONS',
                'full_name' => 'Interactive Organization of Natura Sciences',
                'description' => 'Advancing research, scientific inquiry, environmental conservation, biology, and chemistry education.',
                'adviser_name' => 'Prof. Marie Curie', 'members_note' => 'Open to BSEd Science majors and science enthusiasts',
            ],

            // College of Hospitality and Tourism Management (CHTM - 5)
            [
                'organization_id' => 20, 'college_id' => 5, 'store_id' => null, 'slug' => 'chtmsc', 'short_name' => 'CHTMSC',
                'full_name' => 'CHTM Student Council',
                'description' => 'Governing student council leading tourism campaigns, culinary exhibitions, and hospitality leadership.',
                'adviser_name' => 'Chef Anton Cruz', 'members_note' => 'All CHTM majors',
            ],
            [
                'organization_id' => 21, 'college_id' => 5, 'store_id' => null, 'slug' => 'jahms', 'short_name' => 'JAHMS',
                'full_name' => 'Junior Association of Hospitality Management Students',
                'description' => 'Specializing in hotel operations, culinary arts, front office management, and banquet service.',
                'adviser_name' => 'Chef Auguste Escoffier', 'members_note' => 'Open to BS Hospitality Management majors',
            ],
            [
                'organization_id' => 22, 'college_id' => 5, 'store_id' => null, 'slug' => 'ltsp', 'short_name' => 'LTSP',
                'full_name' => 'League of Tourism Students of the Philippines – GC Chapter',
                'description' => 'Championing sustainable tourism, tour guiding, airline ticketing, and travel management.',
                'adviser_name' => 'Prof. Marco Polo', 'members_note' => 'Open to BS Tourism Management majors',
            ],

            // College-wide / General (NULL)
            [
                'organization_id' => 23, 'college_id' => null, 'store_id' => null, 'slug' => 'ssc', 'short_name' => 'SSC',
                'full_name' => 'Supreme Student Council',
                'description' => 'The highest governing student body of Gordon College representing all academic disciplines and student interests.',
                'adviser_name' => 'Prof. Mark Santos', 'members_note' => 'All enrolled Gordon College students',
            ],
            [
                'organization_id' => 24, 'college_id' => null, 'store_id' => null, 'slug' => 'rotaract', 'short_name' => 'Rotaract Club',
                'full_name' => 'Rotaract Club of Gordon College',
                'description' => 'Youth service organization fostering leadership, community action, and civic responsibility.',
                'adviser_name' => 'Dr. Roberto Gomez', 'members_note' => 'Open to all service-oriented students',
            ],
            [
                'organization_id' => 25, 'college_id' => null, 'store_id' => null, 'slug' => 'samfil', 'short_name' => 'Samahang Filipino',
                'full_name' => 'Gordon College Samahang Filipino',
                'description' => 'College-wide cultural and literary society dedicated to Filipino language, heritage, and national arts.',
                'adviser_name' => 'Prof. Lilia Mendoza', 'members_note' => 'Open to all enthusiasts of Philippine culture',
            ],
            [
                'organization_id' => 26, 'college_id' => null, 'store_id' => null, 'slug' => 'commsoc', 'short_name' => 'Communication Society',
                'full_name' => 'Gordon College Communication Society',
                'description' => 'Premier student organization developing media literacy, journalism, public speaking, and broadcasting.',
                'adviser_name' => 'Prof. Christine Valenzuela', 'members_note' => 'Open to Communication students and campus creators',
            ],
            [
                'organization_id' => 27, 'college_id' => null, 'store_id' => null, 'slug' => 'adepts', 'short_name' => 'GC ADEPTS',
                'full_name' => 'Art Discipline and Effervescent P.E. Trusted Students (GC ADEPTS)',
                'description' => 'Dedicated to physical wellness, sportsmanship, performing arts, and wellness education across the campus.',
                'adviser_name' => 'Coach Ferdinand Castro', 'members_note' => 'Open to athletes, performers, and fitness advocates',
            ],
            // Linked from the /organizations page (Elijah's list), added 2026-11-26 so every card opens a real row.
            [
                'organization_id' => 28, 'college_id' => 3, 'store_id' => null, 'slug' => 'nso', 'short_name' => 'NSO',
                'full_name' => 'CAHS Nursing Student Organization',
                'description' => 'The CAHS Nursing Student Organization supports nursing students through skills training, community health activities, and peer review.',
                'adviser_name' => null, 'members_note' => 'Open to BS Nursing students',
            ],
            [
                'organization_id' => 29, 'college_id' => null, 'store_id' => null, 'slug' => 'forefront', 'short_name' => 'The Forefront',
                'full_name' => 'Gordon College The Forefront',
                'description' => 'The Gordon College Forefront is the official student publication of Gordon College, delivering news and features to the student body.',
                'adviser_name' => null, 'members_note' => 'Writers, editors and photojournalists',
            ],
        ];

        foreach ($organizations as $org) {
            Organization::updateOrCreate(['organization_id' => $org['organization_id']], $org);
        }

        $events = [
            [1, 1, 'CCS Tech Week 2026', '2026-11-25'],
            [2, 1, 'GCfy Hackathon & Coding Contest', '2026-12-05'],
            [3, 2, 'IT Networking Bootcamp & Cisco Workshop', '2026-12-10'],
            [4, 3, 'Pixel Odyssey: 3D Art & Game Design Showcase', '2026-12-12'],
            [5, 4, 'AlgoLeague: Algorithmic Problem Solving Sprint', '2026-12-08'],
            [6, 5, 'Student Entrepreneurs Trade Fair 2026', '2026-11-28'],
            [7, 6, 'Digital Brand Acceleration Summit', '2026-12-02'],
            [8, 7, 'FinTech & Capital Investment Forum', '2026-12-07'],
            [9, 8, 'Strategic People Operations Conference', '2026-12-09'],
            [10, 9, 'Mock CPA Board Examinations & Auditing Clinic', '2026-12-14'],
            [11, 10, 'Tariff Valuation & Customs Brokerage Forum', '2026-12-11'],
            [12, 11, 'Maternal Care & Newborn Clinical Skills Workshop', '2026-12-03'],
            [13, 12, 'Vital Signs & Emergency Triage Medical Simulation', '2026-12-06'],
            [14, 13, 'Community Health Outreach & Blood Donation Drive', '2026-12-15'],
            [15, 14, 'Pedagogy in the Digital Era Educators Colloquium', '2026-12-04'],
            [16, 15, 'Early Childhood Play-Based Learning Expo', '2026-12-08'],
            [17, 16, 'Math Olympiad & Sudoku Speed Challenge', '2026-12-01'],
            [18, 17, 'Literary Arts Festival & Spoken Word Night', '2026-12-07'],
            [19, 18, 'Philippine Heritage & Civic History Colloquium', '2026-12-13'],
            [20, 19, 'EcoScience Fair & Biodiversity Symposium', '2026-12-11'],
            [21, 20, 'Hospitality & Tourism Industry Leaders Forum', '2026-12-03'],
            [22, 21, 'Culinary Masters Cooking & Table Setting Expo', '2026-12-12'],
            [23, 22, 'Eco-Tourism Destinations & Tour Itinerary Showcase', '2026-12-09'],
            [24, 23, 'Gordon College University Week General Assembly', '2026-11-27'],
            [25, 24, 'Rotaract Coastal Clean-Up & Mangrove Planting', '2026-12-06'],
            [26, 25, 'Buwan ng Wika: Pagbasa at Pagsulat ng Sanaysay', '2026-12-02'],
            [27, 26, 'Campus Journalism & Broadcasting Workshop', '2026-12-14'],
            [28, 27, 'GC ADEPTS Inter-College Sports & Fitness Jam', '2026-12-16'],
        ];

        foreach ($events as [$eventId, $orgId, $name, $date]) {
            OrganizationEvent::updateOrCreate(['event_id' => $eventId], [
                'organization_id' => $orgId,
                'name' => $name,
                'event_date' => $date,
            ]);
        }

        $services = [
            // CCS (1)
            [1, 1, 'Computer Laboratory Printing & Thesis Binding Assistance'],
            [2, 1, 'Software Installation & Version Control Workshops'],
            [3, 1, 'Hardware Diagnostics & Technical Consultation'],
            // CBA (2)
            [4, 2, 'Business Incubation & Pitch Deck Consultation'],
            [5, 2, 'Accounting Clinic & Financial Literacy Seminars'],
            [6, 2, 'Tariff & Customs Declaration Advisory'],
            // CAHS (3)
            [7, 3, 'Campus First Aid & Emergency Response Training'],
            [8, 3, 'Vital Signs Health Check & Clinical Screening'],
            [9, 3, 'Community Maternal Health Advisory'],
            // CEAS (4)
            [10, 4, 'Peer Tutoring & Remedial Mathematics Assistance'],
            [11, 4, 'Speech Laboratory & Communication Coaching'],
            [12, 4, 'Lesson Plan & Visual Aid Development Workshop'],
            // CHTM (5)
            [13, 5, 'Event Catering & Banquet Hospitality Services'],
            [14, 5, 'Tour Guiding & Itinerary Planning Assistance'],
            [15, 5, 'Barista & Food Preparation Demonstrations'],
            // IGS (6)
            [16, 6, 'Graduate Research Methodology & Thesis Advisory'],
            [17, 6, 'Statistical Data Analysis & Journal Publication Clinic'],
        ];

        foreach ($services as [$serviceId, $collegeId, $name]) {
            CollegeService::updateOrCreate(['service_id' => $serviceId], [
                'college_id' => $collegeId,
                'name' => $name,
            ]);
        }
    }
}
