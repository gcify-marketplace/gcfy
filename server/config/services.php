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

    'brevo' => [
        'key' => env('BREVO_API_KEY'),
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

    // GC Campus Helpbot AI (App\Services\Support\AiChatClient). Default and only active provider:
    // Google Gemini (Google AI Studio free tier). AI_PROVIDERS can list more, tried in order
    // (e.g. "gemini,openrouter"); a provider without a key is skipped. OpenRouter stays as an
    // optional backup: it refused every request from our account (2026-11-25).
    // Each provider's models are tried in order too. Keys stay on the server; the browser never sees them.
    'ai' => [
        'providers' => array_values(array_filter(array_map('trim', explode(',', (string) env('AI_PROVIDERS', 'gemini'))))),
        'timeout' => (int) env('AI_TIMEOUT', 20),

        'gemini' => [
            // AI_API_KEY / AI_URL / AI_MODELS / AI_REASONING_EFFORT are the older names (still read).
            'key' => env('GEMINI_API_KEY', env('AI_API_KEY')),
            'url' => env('GEMINI_URL', env('AI_URL', 'https://generativelanguage.googleapis.com/v1beta/openai/chat/completions')),
            'models' => array_values(array_filter(array_map('trim', explode(',', (string) env('GEMINI_MODELS', env('AI_MODELS', 'gemini-3.5-flash,gemini-flash-latest')))))),
            // Gemini "thinks" first and that eats the reply budget: none = fast, complete answers.
            'reasoning_effort' => env('GEMINI_REASONING_EFFORT', env('AI_REASONING_EFFORT', 'none')),
        ],

        'openrouter' => [
            'key' => env('OPENROUTER_API_KEY'),
            'url' => env('OPENROUTER_URL', 'https://openrouter.ai/api/v1/chat/completions'),
            // OpenRouter gets the whole list in one request and does the fallback itself.
            'models' => array_values(array_filter(array_map('trim', explode(',', (string) env('OPENROUTER_MODELS', 'google/gemma-4-31b-it:free,nvidia/nemotron-3.5-lightning:free,openrouter/free'))))),
            'reasoning_effort' => env('OPENROUTER_REASONING_EFFORT'),
        ],
    ],

    // Google OAuth 2.0 Sign-In (App\Http\Controllers\Auth\GoogleAuthController).
    'google' => [
        'client_id' => env('GOOGLE_CLIENT_ID'),
        'client_secret' => env('GOOGLE_CLIENT_SECRET'),
        // Leave GOOGLE_REDIRECT_URI unset locally to auto-match the current host (localhost or 127.0.0.1).
        'redirect' => env('GOOGLE_REDIRECT_URI'),
    ],
];
