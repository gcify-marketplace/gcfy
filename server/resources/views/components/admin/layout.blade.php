@props([
    'active',
    'title',
    'subtitle' => null,
])

<x-main-layout>
    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8 space-y-6">
        {{-- Persistent top navigation bar: anchored above the header so it never shifts across tabs --}}
        <div class="border-b border-gray-200">
            @include('admin.partials.nav', ['active' => $active])
        </div>

        {{-- Standardized page header --}}
        <header class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div class="min-w-0">
                <p class="text-xs font-semibold uppercase tracking-wider text-brand">Platform Administration</p>
                <h1 class="mt-1 text-2xl font-bold tracking-tight text-gray-900 sm:text-3xl">{{ $title }}</h1>
                @if ($subtitle)
                    <p class="mt-1 max-w-3xl text-sm text-gray-500">{{ $subtitle }}</p>
                @endif
            </div>
            @isset($actions)
                <div class="flex shrink-0 flex-wrap items-center gap-2">
                    {{ $actions }}
                </div>
            @endisset
        </header>

        {{-- Centralized flash & validation banners --}}
        @if (session('status'))
            <div role="status" class="rounded-2xl border border-green-200 bg-green-50 px-4 py-3 text-sm font-medium text-green-800">
                {{ session('status') }}
            </div>
        @endif
        @if (session('error'))
            <div role="alert" class="rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-800">
                {{ session('error') }}
            </div>
        @endif
        @if ($errors->any())
            <div role="alert" class="rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-800">
                {{ $errors->first() }}
            </div>
        @endif

        {{-- Page content --}}
        <div class="space-y-6">
            {{ $slot }}
        </div>
    </div>
</x-main-layout>
