@props(['values' => [], 'years' => [], 'stroke' => 'stroke-teal', 'unit' => 'data'])

@php
    $points = array_values(array_map('floatval', $values));
    $count = count($points);
    $labels = array_values($years);

    $coords = [];

    if ($count > 1) {
        $min = min($points);
        $max = max($points);
        $span = $max - $min;

        foreach ($points as $i => $value) {
            $x = ($i / ($count - 1)) * 100;
            // Garis datar kalau semua nilai sama -> taruh di tengah.
            $y = $span > 0 ? 28 - (($value - $min) / $span) * 24 : 16;
            $coords[] = ['x' => round($x, 2), 'y' => round($y, 2), 'v' => $value, 'l' => $labels[$i] ?? null];
        }
    }

    $path = implode(' ', array_map(fn ($c) => $c['x'].','.$c['y'], $coords));
    $summary = implode(', ', array_map(fn ($c) => ($c['l'] ?? '').': '.$c['v'], $coords));
@endphp

@if ($count > 1)
    <div {{ $attributes->merge(['class' => 'relative']) }} role="img" aria-label="{{ $unit }} per tahun — {{ $summary }}">
        <svg viewBox="0 0 100 32" preserveAspectRatio="none" class="block h-8 w-full" aria-hidden="true">
            <polyline points="{{ $path }}"
                      fill="none"
                      stroke="currentColor"
                      stroke-width="2.5"
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      vector-effect="non-scaling-stroke"
                      class="{{ $stroke }}" />
        </svg>

        {{-- Zona hover per titik: garis pandu + tooltip --}}
        <div class="absolute inset-0 flex" aria-hidden="true">
            @foreach ($coords as $i => $c)
                <div class="group relative flex-1">
                    <span class="pointer-events-none absolute inset-y-0 left-1/2 hidden w-px -translate-x-1/2 bg-ink/25 group-hover:block"></span>
                    <span class="pointer-events-none absolute left-1/2 top-[calc(100%-1px)] hidden h-1.5 w-1.5 -translate-x-1/2 -translate-y-1/2 rounded-full border border-ink bg-white group-hover:block"></span>

                    <span class="pointer-events-none absolute bottom-full z-20 mb-1.5 hidden whitespace-nowrap border-2 border-ink bg-white px-1.5 py-0.5 text-[9px] font-bold leading-none shadow-hard-2 group-hover:block
                                 {{ $i === 0 ? 'left-0' : ($i === $count - 1 ? 'right-0' : 'left-1/2 -translate-x-1/2') }}">
                        {{ $c['l'] }} · {{ $c['v'] }}
                    </span>
                </div>
            @endforeach
        </div>
    </div>
@endif
