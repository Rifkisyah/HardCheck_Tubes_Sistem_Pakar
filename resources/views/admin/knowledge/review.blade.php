@extends('layouts.app')

@section('title', 'Review basis pengetahuan · Admin')

@section('content')
<section class="mx-auto max-w-6xl space-y-7">
    <div>
        <a class="clay-btn clay-btn-secondary h-11 px-5 text-sm" href="{{ route('admin.knowledge.index') }}">
            <x-clay.icon name="arrow-left" class="size-4" />
            <span>Kembali ke basis pengetahuan</span>
        </a>
        <div class="mt-5 flex flex-wrap items-center gap-3">
            <h1 class="text-3xl font-extrabold tracking-tight sm:text-4xl">Review versi {{ $version->version }}</h1>
            <x-clay.badge variant="warning">Draft</x-clay.badge>
        </div>
        <p class="mt-2 max-w-3xl leading-relaxed text-[#475569]">Periksa kelengkapan aturan, sumber, skala jawaban, dan saran sebelum menerbitkan. Publish akan menjalankan validasi yang sama sekali lagi.</p>
    </div>

    <x-clay.card variant="dense" padding="p-6 sm:p-8">
        <h2 class="text-xl font-extrabold">Ringkasan versi</h2>
        <div class="mt-5 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <article class="clay-recessed-panel p-5">
                <p class="font-display text-sm font-bold text-[#475569]">Aturan aktif</p>
                <p class="font-display mt-2 text-3xl font-extrabold text-[#1E293B]">{{ $summary['active_rules'] }} <span class="text-base font-bold text-[#475569]">/ {{ $summary['rules'] }}</span></p>
                <p class="mt-1 text-xs text-[#475569]">{{ $summary['inactive_rules'] }} nonaktif</p>
            </article>
            <article class="clay-recessed-panel p-5">
                <p class="font-display text-sm font-bold text-[#475569]">Sumber pada aturan aktif</p>
                <p class="font-display mt-2 text-3xl font-extrabold text-[#1E293B]">{{ $summary['active_rule_sources'] }}</p>
                <a class="clay-btn clay-btn-secondary mt-3 h-11 px-4 text-xs text-[#0284C7]" href="{{ route('admin.sources.index') }}">
                    <span>Kelola sumber</span>
                    <x-clay.icon name="arrow-right" class="size-3.5" />
                </a>
            </article>
            <article class="clay-recessed-panel p-5">
                <p class="font-display text-sm font-bold text-[#475569]">Skala jawaban</p>
                <p class="font-display mt-2 text-3xl font-extrabold text-[#1E293B]">{{ $summary['answer_options'] }} <span class="text-base font-bold text-[#475569]">/ 9</span></p>
                <p class="mt-1 text-xs text-[#475569]">{{ $summary['unknown_options'] }} opsi Tidak Tahu</p>
            </article>
            <article class="clay-recessed-panel p-5">
                <p class="font-display text-sm font-bold text-[#475569]">Saran aktif</p>
                <p class="font-display mt-2 text-3xl font-extrabold text-[#1E293B]">{{ $summary['active_solutions'] }}</p>
                <p class="mt-1 text-xs text-[#475569]">Saran yang tampil harus lolos tinjauan keselamatan.</p>
            </article>
        </div>

        <dl class="mt-6 grid gap-4 border-t border-white/70 pt-5 text-sm sm:grid-cols-2">
            <div><dt class="text-[#475569]">Dibuat oleh</dt><dd class="font-display mt-0.5 font-bold text-[#1E293B]">{{ $version->creator?->name ?? '—' }}</dd></div>
            <div><dt class="text-[#475569]">Waktu dibuat</dt><dd class="font-display mt-0.5 font-bold text-[#1E293B]">{{ $version->created_at?->format('d M Y H:i') ?? '—' }}</dd></div>
            <div class="sm:col-span-2"><dt class="text-[#475569]">Catatan</dt><dd class="mt-0.5 font-medium text-[#1E293B]">{{ $version->notes ?: 'Tidak ada catatan perubahan.' }}</dd></div>
        </dl>
    </x-clay.card>

    @if ($issues === [])
        <x-clay.alert variant="success" role="status">
            <h2 class="font-extrabold text-emerald-950">Validasi lolos</h2>
            <p class="mt-1 leading-relaxed text-emerald-950">Versi memenuhi pemeriksaan aturan, provenance, cakupan hardware, skala, dan keselamatan yang berlaku saat ini. Publish akan mengunci versi ini sebagai basis untuk konsultasi baru.</p>
        </x-clay.alert>
    @else
        <x-clay.alert variant="danger" role="alert">
            <h2 class="font-extrabold text-rose-950">Belum dapat diterbitkan · {{ count($issues) }} hal perlu diperbaiki</h2>
            <ul class="mt-3 list-disc space-y-2 pl-5 leading-relaxed text-rose-950">
                @foreach ($issues as $issue)
                    <li>{{ $issue }}</li>
                @endforeach
            </ul>
        </x-clay.alert>
    @endif

    <div class="glass-card-dense flex flex-wrap items-center justify-between gap-4 p-5 sm:p-6">
        <a class="clay-btn clay-btn-secondary h-12 px-6 text-sm" href="{{ route('admin.knowledge.rules.index', $version) }}">
            <x-clay.icon name="sliders" class="size-4" />
            <span>Perbaiki aturan</span>
        </a>
        @if ($issues === [])
            <form
                method="POST"
                action="{{ route('admin.knowledge.publish', $version) }}"
                data-confirm-title="Terbitkan versi {{ $version->version }}?"
                data-confirm-message="Versi ini akan dikunci dan langsung dipakai sebagai basis untuk konsultasi baru."
                data-confirm-label="Ya, terbitkan versi"
                data-confirm-variant="primary"
            >
                @csrf
                <button class="clay-btn clay-btn-primary h-12 px-6 text-sm" type="submit">
                    <x-clay.icon name="shield-check" class="size-4" />
                    <span>Terbitkan versi</span>
                </button>
            </form>
        @else
            <button class="clay-btn clay-btn-secondary h-12 px-6 text-sm" type="button" disabled>Perbaiki validasi sebelum publish</button>
        @endif
    </div>
</section>
@endsection
