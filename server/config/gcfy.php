<?php

// Marketplace rules the team can tune without code changes (set in .env).

return [

    // Platform fee (decided 2026-11-26): each store's first N completed orders are free (the "trial"),
    // then GC Marketplace keeps this % of every completed order. Recorded as orders.platform_fee_amount
    // plus a negative 'fee' row in store_transactions.
    'platform_fee_percent' => (float) env('GCFY_PLATFORM_FEE_PERCENT', 5),
    'fee_free_orders' => (int) env('GCFY_FEE_FREE_ORDERS', 10),

    // Returns & Refunds: a buyer may ask to return a completed order within this many days.
    'return_window_days' => (int) env('GCFY_RETURN_WINDOW_DAYS', 7),

    // Meet-up scheduling: how far ahead a buyer may book, and the hours meet-ups happen on campus.
    'meetup_days_ahead' => 30,
    'meetup_hours' => ['from' => '07:00', 'to' => '18:00', 'step_minutes' => 30],

    // Times shown to people (chat bubbles, day dividers). The app stores UTC; GCfy users are in the Philippines.
    'display_timezone' => env('GCFY_DISPLAY_TIMEZONE', 'Asia/Manila'),

];
