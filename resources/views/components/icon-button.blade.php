@props([
    'label',
    'active' => false,
    /** When true, parent Alpine owns `tip` (and may own `open` to hide the tooltip). */
    'managed' => false,
])

@php
    $hasPressedBinding = $attributes->has('aria-pressed')
        || $attributes->has(':aria-pressed')
        || $attributes->has('x-bind:aria-pressed');
    $tooltipShow = $managed ? 'tip && (typeof open === \'undefined\' || !open)' : 'tip';
@endphp

<span
    class="relative inline-flex"
    @if(! $managed) x-data="{ tip: false }" @endif
    x-on:mouseenter="tip = true"
    x-on:mouseleave="tip = false"
    x-on:focusin="tip = true"
    x-on:focusout="tip = false"
>
    <button
        {{ $attributes
            ->class(['ki-icon-btn', 'active' => (bool) $active])
            ->merge(array_filter([
                'type' => 'button',
                'aria-label' => $label,
                'aria-pressed' => $hasPressedBinding ? null : ($active ? 'true' : 'false'),
            ])) }}
    >
        {{ $slot }}
    </button>
    <span
        x-show="{{ $tooltipShow }}"
        x-cloak
        role="tooltip"
        class="pointer-events-none absolute left-1/2 top-full z-20 mt-2 -translate-x-1/2 whitespace-nowrap rounded-md bg-gray-900 px-3 py-1.5 text-xs text-white shadow-lg"
    >{{ $label }}</span>
</span>
