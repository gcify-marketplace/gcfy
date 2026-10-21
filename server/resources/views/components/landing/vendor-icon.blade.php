{{--
  inline SVG, no icon package on purpose
--}}
@props(['name'])

<svg {{ $attributes->merge(['class' => '']) }} xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
  @switch($name)
    @case('print')
      <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 7.5h10.5m-10.5 0v7.5h10.5V7.5m-10.5 0h10.5V4.5a2.25 2.25 0 00-2.25-2.25H8.25A2.25 2.25 0 006 4.5V7.5z" />
      <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v3m0 0h3m-3 0h-3" />
      @break
    @case('alteration')
      <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 5.25a3 3 0 00-3 3m3 0a3 3 0 013 3m-18 0a3 3 0 003 3m-3 0a3 3 0 013 3M13.5 10.5V13.5m0 0V21m0-10.5h8.25M2.25 12h3.75m0 0h8.25M2.25 15.75h15.75" />
      @break
    @case('repair')
      <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 1.5H8.25A2.25 2.25 0 006 3.75V20.25A2.25 2.25 0 008.25 22.5h7.5A2.25 2.25 0 0018 20.25V3.75a2.25 2.25 0 00-2.25-2.25H13.5m-3 0V3h3V1.5m-3 0h3" />
      <path stroke-linecap="round" stroke-linejoin="round" d="M12 18v-3m0 0h3m-3 0h-3" />
      @break
    @case('tailoring')
      <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v18m-6-15h12a1.5 1.5 0 011.5 1.5v3.75a1.5 1.5 0 01-1.5 1.5h-12A1.5 1.5 0 016 10.5V6a1.5 1.5 0 011.5-1.5H12z" />
      <path stroke-linecap="round" stroke-linejoin="round" d="M9 15h6" />
      @break
    @case('binding')
      <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.864 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25" />
      @break
  @endswitch
</svg>
