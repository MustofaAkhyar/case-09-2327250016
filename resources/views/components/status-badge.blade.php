@props(['status'])

@php
    $map = [
        // Status pendaftaran dan pengajuan
        'pending' => ['warning', 'Menunggu'],
        'approved' => ['success', 'Disetujui'],
        'rejected' => ['danger', 'Ditolak'],
        // Status pengumuman
        'published' => ['success', 'Dipublikasikan'],
        'draft' => ['secondary', 'Draft'],
    ];

    [$color, $label] = $map[$status] ?? ['secondary', ucfirst((string) $status)];
@endphp

<span {{ $attributes->merge(['class' => "badge rounded-pill text-bg-{$color}"]) }}>{{ $label }}</span>
