@props([
    'variant' => 'info',
])

@php
    $config = match ($variant) {
        'success' => [
            'box' => 'border-emerald-200/80 bg-emerald-50/75 text-emerald-950',
            'orb' => 'from-emerald-400 to-emerald-600',
            'icon' => 'check',
        ],
        'warning' => [
            'box' => 'border-amber-200/80 bg-amber-50/80 text-amber-950',
            'orb' => 'from-amber-400 to-amber-600',
            'icon' => 'alert-triangle',
        ],
        'danger' => [
            'box' => 'border-rose-200/85 bg-rose-50/80 text-rose-950',
            'orb' => 'from-rose-400 to-rose-600',
            'icon' => 'x',
        ],
        default => [
            'box' => 'border-white/80 bg-white/60 text-[#1E293B]',
            'orb' => 'from-sky-400 to-blue-600',
            'icon' => 'info',
        ],
    };
@endphp

<div {{ $attributes->merge(['class' => "relative overflow-hidden rounded-[24px] border p-5 shadow-glassCard backdrop-blur-xl {$config['box']}"]) }}>
    <div class="flex items-start gap-4">
        <span class="clay-orb mt-0.5 size-9 shrink-0 bg-gradient-to-br {{ $config['orb'] }}" aria-hidden="true">
            <x-clay.icon :name="$config['icon']" class="size-4" />
        </span>
        <div class="min-w-0 flex-1 text-sm leading-relaxed">
            {{ $slot }}
        </div>
    </div>
</div>
