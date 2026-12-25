@props(['status'])

@php
    $key = strtolower((string) $status);

    $labels = [
        'dijadwalkan' => 'Dijadwalkan',
        'berlangsung' => 'Berlangsung',
        'selesai' => 'Selesai',
        'dibatalkan' => 'Dibatalkan',
        'penting' => 'Penting',
        'normal' => 'Normal',
        'draft' => 'Draf',
        'published' => 'Terbit',
    ];

    $classes = [
        'dijadwalkan' => 'bg-status-scheduled text-on-status-scheduled',
        'berlangsung' => 'bg-status-ongoing text-on-status-ongoing',
        'selesai' => 'bg-status-completed text-on-status-completed',
        'dibatalkan' => 'bg-status-cancelled text-on-status-cancelled',
        'penting' => 'bg-gold-container text-on-gold-container',
        'normal' => 'bg-secondary-container text-on-secondary-container',
        'draft' => 'bg-status-draft text-on-status-draft',
        'published' => 'bg-status-published text-on-status-published',
    ];

    $label = $labels[$key] ?? ucfirst($key);
    $colorClass = $classes[$key] ?? 'bg-surface-container text-on-surface-variant';
@endphp

<span
    role="status"
    {{ $attributes->merge(['class' => "inline-flex items-center whitespace-nowrap px-gutter-sm py-gutter-xs rounded-full font-label text-label-md {$colorClass}"]) }}
>
    {{ $label }}
</span>
