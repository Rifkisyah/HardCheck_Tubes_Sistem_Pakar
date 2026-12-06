@props([
    'variant' => 'glass',
    'interactive' => false,
    'padding' => 'p-6 sm:p-8',
])

@php
    $baseClass = match ($variant) {
        'dense', 'solid' => 'glass-card-dense',
        'deep' => 'glass-card-deep',
        default => 'glass-card',
    };
    $interactiveClass = $interactive ? 'glass-card-interactive' : '';
@endphp

<div {{ $attributes->merge(['class' => trim("{$baseClass} {$interactiveClass} {$padding}")]) }}>
    <div class="relative z-10 flex h-full flex-col">
        {{ $slot }}
    </div>
</div>
