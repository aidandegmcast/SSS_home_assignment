@php
    $badges = [
        'good'            => ['Good price',      'text-bg-success'],
        'fair'            => ['Fair price',      'text-bg-primary'],
        'high'            => ['High price',      'text-bg-danger'],
        'not_enough_data' => ['Not enough data', 'text-bg-light border'],
    ];

    [$label, $class] = $badges[$rating ?? 'not_enough_data'] ?? $badges['not_enough_data'];
@endphp

<span class="badge rounded-pill {{ $class }}">{{ $label }}</span>