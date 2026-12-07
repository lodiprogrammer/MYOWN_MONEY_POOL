@props([
    'value' => 0,           // nilai saat ini (misal 7500000)
    'max' => 100,           // target (misal 12000000)
    'color' => null,        // 'blue' | 'green' | 'red' | null (default kuning)
    'size' => null,         // 'thin' | 'thick' | null
    'label' => null,        // teks kiri (misal "Dana Darurat")
    'showPercent' => false, // tampilkan % di kanan bar
    'animate' => true,      // animasi fill saat load
])

@php
    $max = (float) $max;
    $value = (float) $value;
    $pct = $max > 0 ? min(100, max(0, ($value / $max) * 100)) : 0;

    $barClass = 'soft-progress-bar';
    if ($color === 'blue')  $barClass .= ' is-blue';
    if ($color === 'green') $barClass .= ' is-green';
    if ($color === 'red')   $barClass .= ' is-red';

    $wrapClass = 'soft-progress';
    if ($size === 'thin')  $wrapClass .= ' is-thin';
    if ($size === 'thick') $wrapClass .= ' is-thick';
@endphp

<div {{ $attributes->merge(['class' => 'w-100']) }}>
    @if ($label || $showPercent)
        <div class="d-flex justify-content-between small mb-1">
            <span class="font-weight-semibold">{{ $label }}</span>
            @if ($showPercent)
                <span class="text-muted">{{ number_format($pct, 1) }}%</span>
            @endif
        </div>
    @endif

    <div class="{{ $wrapClass }}">
        <div class="{{ $barClass }} {{ $animate ? 'animate-on-load' : '' }}"
             data-target-width="{{ $pct }}%"
             style="width: {{ $pct }}%;"></div>
    </div>
</div>