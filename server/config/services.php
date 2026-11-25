<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Resend, Postmark, AWS, and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    // GC Campus Helpbot AI (App\Services\Support\AiChatClient). Any OpenAI-compatible chat API:
    // Google Gemini (current), OpenRouter, Groq... The key stays on the server; the browser never sees it.
    // AI_MODELS is a comma-separated list, tried in order when a model is busy, retired or slow.
    // No key = the helpbot answers from the FAQ only. The old OPENROUTER_* names still work.
    'ai' => [
        'key' => env('AI_API_KEY', env('OPENROUTER_API_KEY')),
        'url' => env('AI_URL', env('OPENROUTER_URL', 'https://generativelanguage.googleapis.com/v1beta/openai/chat/completions')),
        'models' => array_values(array_filter(array_map('trim', explode(',', (string) env(
            'AI_MODELS',
            env('OPENROUTER_MODELS', 'gemini-3.5-flash,gemini-flash-latest')
        ))))),
        // Gemini "thinks" before answering and that counts against the token budget: "none" keeps
        // replies fast and complete. Empty = don't send the setting (e.g. for OpenRouter).
        'reasoning_effort' => env('AI_REASONING_EFFORT', 'none'),
        'timeout' => (int) env('AI_TIMEOUT', 20),
    ],
];
