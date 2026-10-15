<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased">
        {{-- TODO(manual): artistic background - replace bg-gray-100 with the mockup image, e.g.
             style="background-image: url({{ asset('images/auth/bg-pattern.png') }}); background-size: cover;" --}}
        <div class="min-h-screen w-full bg-gray-100 relative overflow-hidden flex items-center justify-center p-4 sm:p-8">

            {{-- Background decoration: soft brand-colored accents --}}
            <div class="absolute inset-0 pointer-events-none overflow-hidden z-0">
                <div class="absolute -top-24 -left-24 w-96 h-96 bg-brand opacity-10 rounded-full blur-3xl"></div>
                <div class="absolute -bottom-24 -right-24 w-96 h-96 bg-brand opacity-10 rounded-full blur-3xl"></div>
            </div>

            {{-- Mobile: horizontal snap carousel | Desktop: split grid --}}
            <div class="relative z-10 flex flex-row lg:grid lg:grid-cols-2 overflow-x-auto lg:overflow-visible snap-x snap-mandatory lg:snap-none w-full max-w-6xl mx-auto">

                {{-- Branding card --}}
                <div class="w-full flex-shrink-0 snap-center p-2 sm:p-4 lg:p-0">
                    <div class="bg-brand text-white rounded-[2rem] shadow-2xl overflow-hidden h-full min-h-[600px] flex items-center justify-center animate-fade-in-up">
                        <x-auth-branding />
                    </div>
                </div>

                {{-- Auth form card --}}
                <div class="w-full flex-shrink-0 snap-center p-2 sm:p-4 lg:p-0">
                    <div class="bg-white rounded-[2rem] shadow-2xl overflow-hidden h-full min-h-[600px] flex flex-col sm:justify-center items-center px-6 py-8 sm:p-8 animate-fade-in-up">
                        <div class="w-full max-w-md">
                            {{ $slot }}
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </body>
</html>
