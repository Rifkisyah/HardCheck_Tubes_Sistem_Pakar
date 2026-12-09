@extends('layouts.app')

@section('title', 'Dashboard · HardCheck')

@section('content')
<section class="space-y-9">
    <div class="max-w-3xl">
        <p class="font-display text-xs font-bold uppercase tracking-widest text-[#0284C7]">Ruang konsultasi</p>
        <h1 class="mt-2 text-3xl font-extrabold tracking-tight sm:text-4xl">Halo, {{ auth()->user()->name }}</h1>
        <p class="mt-3 max-w-2xl text-base leading-relaxed text-[#475569]">Pilih gejala yang Anda alami untuk melihat kemungkinan masalah pada komputer. Hasil ini adalah panduan awal.</p>
    </div>

    @error('knowledge_base')
        <x-clay.alert variant="warning" role="alert">{{ $message }}</x-clay.alert>
    @enderror

    <div class="w-full">
        @if ($activeVersion)
            <form method="POST" action="{{ route('consultations.start') }}" class="glass-card glass-card-interactive w-full p-6 sm:p-9">
                @csrf
                <div class="animate-clay-breathe pointer-events-none absolute -right-10 -top-10 hidden size-44 rounded-full bg-gradient-to-br from-[#38BDF8]/25 to-[#0D9488]/20 blur-xl lg:block" aria-hidden="true"></div>
                <div class="relative z-10 w-full">
                    <x-clay.badge variant="accent">Konsultasi baru</x-clay.badge>
                    <h2 class="mt-4 text-2xl font-extrabold tracking-tight sm:text-3xl">Mulai dari gejala yang Anda kenali.</h2>
                    <p class="mt-3 max-w-3xl leading-relaxed text-[#475569]">Centang gejala yang Anda alami. Anda tidak perlu menjawab pertanyaan teknis atau menentukan tingkat keyakinan.</p>
                    <button class="clay-btn clay-btn-primary mt-7 h-13 w-full px-7 text-base sm:w-auto" type="submit">
                        <span>Mulai konsultasi</span>
                        <x-clay.icon name="arrow-right" class="size-4" />
                    </button>
                </div>
            </form>
        @else
            <x-clay.card class="border-amber-200/80 bg-amber-50/75 p-6 sm:p-8" role="status">
                <x-clay.badge variant="warning">Konsultasi belum tersedia</x-clay.badge>
                <h2 class="mt-4 text-2xl font-extrabold text-amber-950">Konsultasi belum tersedia</h2>
                <p class="mt-2 max-w-xl leading-relaxed text-amber-950">Silakan coba lagi nanti.</p>
            </x-clay.card>
        @endif

    </div>

    <section aria-labelledby="recent-consultations-title" class="space-y-4">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 id="recent-consultations-title" class="text-2xl font-extrabold tracking-tight">Konsultasi terakhir</h2>
                <p class="mt-1 text-sm text-[#475569]">Riwayat hanya dapat dilihat oleh akun Anda.</p>
            </div>
            <a class="clay-btn clay-btn-secondary h-11 px-5 text-sm text-[#0284C7]" href="{{ route('history.index') }}">
                <span>Lihat semua riwayat</span>
                <x-clay.icon name="arrow-right" class="size-4" />
            </a>
        </div>

        <x-clay.card padding="p-4 sm:p-6">
            @forelse ($sessions as $session)
                <div class="flex flex-wrap items-center justify-between gap-4 border-b border-white/70 py-4 first:pt-1 last:border-b-0 last:pb-1">
                    <div>
                        <p class="font-display font-bold text-[#1E293B]">Konsultasi {{ $session->started_at->format('d M Y, H:i') }}</p>
                        <p class="mt-1 text-sm text-[#475569]">{{ $session->status === 'completed' ? 'Selesai' : 'Belum selesai' }}</p>
                    </div>
                    <a class="clay-btn clay-btn-secondary h-11 px-5 text-sm text-[#0284C7]" href="{{ $session->status === 'completed' ? route('consultations.result', $session) : route('consultations.show', $session) }}">
                        <span>{{ $session->status === 'completed' ? 'Lihat hasil' : 'Lanjutkan' }}</span>
                        <x-clay.icon name="arrow-right" class="size-4" />
                    </a>
                </div>
            @empty
                <div class="py-6 text-center sm:py-8">
                    <p class="font-display font-bold text-[#1E293B]">Belum ada konsultasi</p>
                    <p class="mt-1 text-sm text-[#475569]">{{ $activeVersion ? 'Mulai konsultasi untuk melihat kemungkinan masalah.' : 'Konsultasi baru belum tersedia. Silakan coba lagi nanti.' }}</p>
                </div>
            @endforelse
        </x-clay.card>
    </section>
</section>
@endsection
