@props(['status' => 'active'])

@php
    $config = match($status) {
        'active' => [
            'color' => 'bg-green-50 text-green-700 border-green-200',
            'label' => 'Store Status: Active',
            'desc' => 'Your vendor account is verified and fully operational.'
        ],
        'pending' => [
            'color' => 'bg-amber-50 text-amber-700 border-amber-200',
            'label' => 'Verification pending',
            'desc' => 'Your documents are under review.'
        ],
        'suspended' => [
            'color' => 'bg-red-50 text-red-700 border-red-200',
            'label' => 'Store Suspended',
            'desc' => 'Your account has been suspended. Please contact support.'
        ],
        default => [
            'color' => 'bg-gray-50 text-gray-700 border-gray-200',
            'label' => 'Status Unknown',
            'desc' => 'Please contact administration.'
        ],
    };
@endphp

<div {{ $attributes->merge(['class' => 'p-4 rounded-2xl border '.$config['color'].' shadow-sm']) }}>
    <div class="flex items-center gap-3 mb-1">
        <div class="flex h-2 w-2 rounded-full {{ str_contains($config['color'], 'green') ? 'bg-green-500' : (str_contains($config['color'], 'amber') ? 'bg-amber-500' : 'bg-red-500') }}"></div>
        <span class="text-xs font-bold uppercase tracking-wider">{{ $config['label'] }}</span>
    </div>
    <p class="text-[11px] leading-relaxed opacity-80">{{ $config['desc'] }}</p>
    {{-- TODO(backend): bind this to the actual vendor status column --}}
</div>
