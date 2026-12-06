@props([
    'variant' => 'accent',
])

@php
    $styles = match ($variant) {
        'success' => 'bg-emerald-100/85 text-emerald-900 border border-emerald-200/80',
        'warning' => 'bg-amber-100/85 text-amber-950 border border-amber-200/80',
        'danger' => 'bg-rose-100/85 text-rose-900 border border-rose-200/80',
        'info' => 'bg-sky-100/85 text-sky-900 border border-sky-200/80',
        'neutral' => 'bg-[#E5EEF5]/90 text-[#1E293B] border border-white/80',
        default => 'bg-[#0284C7]/12 text-[#0369A1] border border-[#38BDF8]/30',
    };
@endphp

<span {{ $attributes->merge(['class' => "font-display inline-flex items-center gap-1.5 rounded-full px-3.5 py-1.5 text-xs font-bold leading-none tracking-wide {$styles}"]) }}>
    {{ $slot }}
</span>
