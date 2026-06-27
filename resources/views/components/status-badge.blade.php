@props(['status', 'icon' => false])

@php
    $bg = match($status) {
        'hadir' => 'var(--emerald-soft)',
        'izin' => 'var(--blue-soft)',
        'sakit' => 'var(--amber-soft)',
        'alfa' => 'var(--rose-soft)',
        default => 'var(--amber-soft)',
    };
    $cl = match($status) {
        'hadir' => 'var(--emerald)',
        'izin' => 'var(--blue)',
        'sakit' => 'var(--amber)',
        'alfa' => 'var(--rose)',
        default => 'var(--amber)',
    };
    $ic = match($status) {
        'hadir' => 'bi-check-circle-fill',
        'izin' => 'bi-file-text',
        'sakit' => 'bi-thermometer-half',
        'alfa' => 'bi-question-circle-fill',
        default => 'bi-clock',
    };
    $label = match($status) {
        'hadir' => 'Hadir',
        'izin' => 'Izin',
        'sakit' => 'Sakit',
        'alfa' => 'Alfa',
        default => ucfirst($status),
    };
@endphp

<span class="budge" style="background:{{ $bg }};color:{{ $cl }};">
    @if ($icon)<i class="bi {{ $ic }}"></i> @endif{{ $label }}
</span>
