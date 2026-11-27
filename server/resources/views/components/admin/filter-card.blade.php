@props([
    'href',
    'label',
    'value',
    'subtext' => null,
    'active' => false,
])

<a href="{{ $href }}"
   class="block rounded-2xl border p-5 shadow-sm transition {{ $active ? 'border-brand bg-brand-50 ring-1 ring-brand/20' : 'border-gray-200 bg-white hover:border-brand/50 hover:shadow' }}">
    <p class="text-xs font-bold uppercase tracking-wider {{ $active ? 'text-brand' : 'text-gray-500' }}">{{ $label }}</p>
    <p class="mt-2 text-3xl font-black tracking-tight text-gray-900">{{ $value }}</p>
    @if ($subtext !== null)
        <p class="mt-1 text-xs font-medium text-gray-500">{{ $subtext }}</p>
    @endif
</a>
