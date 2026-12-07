@props(['status'])

@php
    $styles = [
        'draft' => 'bg-slate-100 text-slate-700 ring-slate-200',
        'diajukan' => 'bg-sky-50 text-sky-700 ring-sky-200',
        'diproses' => 'bg-amber-50 text-amber-700 ring-amber-200',
        'sebagian' => 'bg-indigo-50 text-indigo-700 ring-indigo-200',
        'selesai' => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
        'diposting' => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
        'dibatalkan' => 'bg-rose-50 text-rose-700 ring-rose-200',
        'aktif' => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
        'nonaktif' => 'bg-slate-100 text-slate-600 ring-slate-200',
        'berjalan' => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
        'rencana' => 'bg-sky-50 text-sky-700 ring-sky-200',
        'belum_lengkap' => 'bg-amber-50 text-amber-700 ring-amber-200',
        'lengkap' => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
        'tersedia' => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
        'belum_tersedia' => 'bg-rose-50 text-rose-700 ring-rose-200',
        'tidak_wajib' => 'bg-slate-100 text-slate-600 ring-slate-200',
        'masuk' => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
        'keluar' => 'bg-rose-50 text-rose-700 ring-rose-200',
        'penyesuaian' => 'bg-amber-50 text-amber-700 ring-amber-200',
        'koreksi' => 'bg-purple-50 text-purple-700 ring-purple-200',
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
    $badgeClass = $styles[$key] ?? 'bg-slate-100 text-slate-700 ring-slate-200';
    $label = $slot->isNotEmpty() ? $slot : ($labels[$key] ?? ucfirst($status));
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5 text-xs font-medium ring-1 ring-inset {$badgeClass}"]) }}>
    <span class="h-1.5 w-1.5 rounded-full bg-current opacity-75"></span>
    {{ $label }}
</span>
