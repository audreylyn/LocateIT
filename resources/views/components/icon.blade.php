<svg {{ $attributes->merge(['class' => 'size-4', 'xmlns' => 'http://www.w3.org/2000/svg', 'fill' => 'none', 'viewBox' => '0 0 24 24', 'stroke' => 'currentColor']) }}>
    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $path }}" />
    @if (isset($circle))
    <circle cx="12" cy="12" r="3" stroke-width="2" />
    @endif
</svg>