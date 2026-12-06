@props([
    'id',
    'title',
    'subtitle' => null,
    'size' => 'md',
])

<dialog id="{{ $id }}" {{ $attributes->merge(['class' => 'clay-modal ' . ($size === 'sm' ? 'clay-modal-sm' : '')]) }} aria-labelledby="{{ $id }}-title">
    <div class="p-6 sm:p-8">
        <div class="flex items-start justify-between gap-4 border-b border-white/70 pb-4">
            <div class="min-w-0">
                <h2 id="{{ $id }}-title" class="font-display text-xl font-extrabold tracking-tight text-[#1E293B] sm:text-2xl">{{ $title }}</h2>
                @if ($subtitle)
                    <p class="mt-1 text-sm leading-relaxed text-[#475569]">{{ $subtitle }}</p>
                @endif
            </div>
            <button class="clay-btn clay-btn-secondary size-11 shrink-0 p-0" type="button" data-modal-close aria-label="Tutup popup">
                <x-clay.icon name="x" class="size-4" />
            </button>
        </div>

        <div class="mt-6">
            {{ $slot }}
        </div>
    </div>
</dialog>
