@props(['status'])

@php
    $styles = [
        'draft' => 'bg-slate-100 text-slate-600',
        'diajukan' => 'bg-sky-50 text-sky-700',
        'diproses' => 'bg-amber-50 text-amber-700',
        'sebagian' => 'bg-indigo-50 text-indigo-700',
        'selesai' => 'bg-emerald-50 text-emerald-700',
        'diposting' => 'bg-emerald-50 text-emerald-700',
        'dibatalkan' => 'bg-rose-50 text-rose-700',
        'aktif' => 'bg-emerald-50 text-emerald-700',
        'nonaktif' => 'bg-slate-100 text-slate-500',
        'berjalan' => 'bg-emerald-50 text-emerald-700',
        'rencana' => 'bg-sky-50 text-sky-700',
        'belum_lengkap' => 'bg-amber-50 text-amber-700',
        'lengkap' => 'bg-emerald-50 text-emerald-700',
        'tersedia' => 'bg-emerald-50 text-emerald-700',
        'belum_tersedia' => 'bg-rose-50 text-rose-700',
        'tidak_wajib' => 'bg-slate-100 text-slate-500',
        'masuk' => 'bg-emerald-50 text-emerald-700',
        'keluar' => 'bg-rose-50 text-rose-700',
        'penyesuaian' => 'bg-amber-50 text-amber-700',
        'koreksi' => 'bg-purple-50 text-purple-700',
    ];

    $labels = [
        'draft' => 'Draft',
        'diajukan' => 'Diajukan',
        'diproses' => 'Diproses',
        'sebagian' => 'Sebagian Diambil',
        'selesai' => 'Selesai',
        'diposting' => 'Diposting',
        'dibatalkan' => 'Dibatalkan',
        'aktif' => 'Aktif',
        'nonaktif' => 'Nonaktif',
        'berjalan' => 'Berjalan',
        'rencana' => 'Direncanakan',
        'belum_lengkap' => 'Belum Lengkap',
        'lengkap' => 'Lengkap',
        'tersedia' => 'Tersedia',
        'belum_tersedia' => 'Belum Tersedia',
        'tidak_wajib' => 'Tidak Wajib',
        'masuk' => 'Masuk',
        'keluar' => 'Keluar',
        'penyesuaian' => 'Penyesuaian',
        'koreksi' => 'Koreksi',
    ];

    $key = strtolower((string) $status);
    $badgeClass = $styles[$key] ?? 'bg-slate-100 text-slate-600';
    $label = $slot->isNotEmpty() ? $slot : ($labels[$key] ?? ucfirst($status));
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center rounded-md px-2 py-0.5 text-xs font-medium {$badgeClass}"]) }}>
    {{ $label }}
</span>
