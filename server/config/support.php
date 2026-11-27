<?php

// Help center content (static copy, edited here). Contact form messages are saved in support_tickets
// (App\Services\SupportService) and answered by admins at /admin/support.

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
            'body' => [
                'Every GC Marketplace order is handed over in person at a campus safe zone. At checkout you pick the spot and a preferred date and time; the seller confirms it, and either of you can reschedule from your orders page.',
                'Meet during school hours (7:00 AM to 6:00 PM) in a busy, well-lit place such as the main lobby or the library entrance. Bring a friend if you like, and never go to a private room or off campus.',
                'Check the item before you pay cash, or before you confirm a GCash payment. When you have it, press "Order received" in My Purchases so the seller gets paid and you can leave a review.',
            ],
        ],
        [
            'category' => 'Account & Security',
            'read_time' => '4 min read',
            'title' => 'Protecting your account and personal data',
            'excerpt' => 'Best practices for keeping your GCfy account secure.',
            'slug' => 'account-security',
            'body' => [
                'Your account is tied to your verified Gordon College e-mail. Use a password you do not use anywhere else, and log out on shared computers in the laboratory.',
                'GC Marketplace staff will never ask for your password or a GCash OTP. Only pay to the GCash account shown on your order, and keep all talks inside the in-app chat so there is a record.',
                'If something looks wrong, block the user from the chat, use "Report Seller" on their store page, or send us a ticket from the Contact page.',
            ],
        ],
        [
            'category' => 'Selling & Payouts',
            'read_time' => '5 min read',
            'title' => 'Getting paid as a student seller',
            'excerpt' => 'An overview of payouts, fees, and settlement timelines.',
            'slug' => 'seller-payouts',
            'body' => [
                'When an order is completed, the sale is added to your store balance (Seller Hub > Payout, or Vendor Hub > Payouts). Each store\'s first 10 completed orders are free; after that GC Marketplace keeps a 5% platform fee per order.',
                'Add a GCash, Maya or bank account in your settings, then request a payout of at least ₱100. An admin approves it and marks it paid once the money is sent; the payout then shows as a line in your ledger.',
                'If a buyer returns an item and you refund it, the refund is taken from your balance and any platform fee for that order is given back.',
            ],
        ],
        [
            'category' => 'Buying & Meetups',
            'read_time' => '2 min read',
            'title' => 'What to do if a meetup falls through',
            'excerpt' => 'Steps to take when a buyer or seller does not show up.',
            'slug' => 'meetup-fallthrough',
            'body' => [
                'Message the other person first from the order\'s chat; most missed meet-ups are just a timing mix-up. Use "Reschedule meet-up" on the order to pick a new date, time or spot.',
                'While an order is still "To Pay", the buyer can cancel it and the stock goes back to the seller. A seller can cancel an order that was not completed.',
                'If the other side does not answer for days or behaves badly, use "Report Seller" or contact support with the order number.',
            ],
        ],
    ],

    'faqs' => [
        [
            'question' => 'How do I verify my student account?',
            'answer' => 'Register using your Gordon College email address and follow the verification link sent to your inbox.',
        ],
        [
            'question' => 'Is GCfy free to use?',
            'answer' => 'Browsing, buying and listing are free. Sellers pay nothing on their first 10 completed orders; after that GC Marketplace keeps 5% of each completed order.',
        ],
        [
            'question' => 'Can I return an item?',
            'answer' => 'Yes, within 7 days after the order is completed. Open My Purchases, press Return / Refund and pick a reason. If the seller approves, bring the item back at a meet-up and they refund you. Admins step in on disputes.',
        ],
        [
            'question' => 'Who can use the marketplace?',
            'answer' => 'GCfy is exclusive to verified Gordon College students, faculty, and staff.',
        ],
    ],

    'contact_subjects_note' => 'Return requests are made from My Purchases (Return / Refund) within 7 days of completion.',

    'contact_subjects' => [
        'General Inquiry',
        'Account Issue',
        'Account Suspension Appeal',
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
