<?php

// TODO(backend): replace with DB-backed data.

return [
    'topics' => [
        ['title' => 'Campus Meetup & Pickups', 'slug' => 'campus-meetup-pickups', 'description' => 'Where and how to hand off items safely on campus.', 'icon' => 'meetup'],
        ['title' => 'Student Verification', 'slug' => 'student-verification', 'description' => 'Confirm your Gordon College email and unlock trading.', 'icon' => 'verification'],
        ['title' => 'Safety & Fraud Escalation', 'slug' => 'safety-fraud-escalation', 'description' => 'Report scams and escalate safety concerns quickly.', 'icon' => 'safety'],
        ['title' => 'Vendor Shop Guidelines', 'slug' => 'vendor-shop-guidelines', 'description' => 'Rules for student vendors and storefront conduct.', 'icon' => 'vendor'],
    ],

    'articles' => [
        [
            'category' => 'Buying & Meetups',
            'read_time' => '3 min read',
            'title' => 'How to safely meet up on campus',
            'excerpt' => 'Tips for arranging safe, convenient meetup spots around Gordon College.',
            'slug' => 'safe-campus-meetups',
        ],
        [
            'category' => 'Account & Security',
            'read_time' => '4 min read',
            'title' => 'Protecting your account and personal data',
            'excerpt' => 'Best practices for keeping your GCfy account secure.',
            'slug' => 'account-security',
        ],
        [
            'category' => 'Selling & Payouts',
            'read_time' => '5 min read',
            'title' => 'Getting paid as a student seller',
            'excerpt' => 'An overview of payouts, fees, and settlement timelines.',
            'slug' => 'seller-payouts',
        ],
        [
            'category' => 'Buying & Meetups',
            'read_time' => '2 min read',
            'title' => 'What to do if a meetup falls through',
            'excerpt' => 'Steps to take when a buyer or seller does not show up.',
            'slug' => 'meetup-fallthrough',
        ],
    ],

    'faqs' => [
        [
            'question' => 'How do I verify my student account?',
            'answer' => 'Register using your Gordon College email address and follow the verification link sent to your inbox.',
        ],
        [
            'question' => 'Is GCfy free to use?',
            'answer' => 'Yes. Browsing and listing are free; optional fees may apply for premium features.',
        ],
        [
            'question' => 'Who can use the marketplace?',
            'answer' => 'GCfy is exclusive to verified Gordon College students, faculty, and staff.',
        ],
    ],

    'contact_subjects' => [
        'General Inquiry',
        'Account Issue',
        'Order Problem',
        'Report a User',
        'Vendor Application',
        'Other',
    ],

    'contact_roles' => [
        'Buyer',
        'Seller',
        'Vendor',
        'Guest',
    ],
];
