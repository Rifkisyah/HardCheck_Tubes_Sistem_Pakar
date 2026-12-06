@extends('layouts.app')

@section('title', 'Riwayat konsultasi · HardCheck')

@section('content')
@php
    $outcomeLabels = [
        'completed' => 'Indikasi tersedia',
        'insufficient_information' => 'Informasi belum cukup',
        'conflict' => 'Bukti bertentangan',
    ];
@endphp
<section class="mx-auto max-w-4xl space-y-7">
    <div>
        <a class="clay-btn clay-btn-secondary h-11 px-5 text-sm" href="{{ route('dashboard') }}">
            <x-clay.icon name="arrow-left" class="size-4" />
            <span>Kembali ke Dashboard</span>
        </a>
        <h1 class="mt-5 text-3xl font-extrabold tracking-tight sm:text-4xl">Riwayat konsultasi</h1>
        <p class="mt-2 text-[#475569]">Daftar ini hanya berisi sesi milik akun Anda. Jawaban tersimpan setelah konsultasi dikirim.</p>
    </div>

    <form class="glass-card-dense flex flex-wrap items-end gap-4 p-5 sm:p-6" method="GET" action="{{ route('history.index') }}">
        <div class="min-w-56 flex-1">
            <label class="clay-label" for="history-status">Status konsultasi</label>
            <select class="clay-input" id="history-status" name="status">
                <option value="" @selected($statusFilter === '')>Semua status</option>
                <option value="in_progress" @selected($statusFilter === 'in_progress')>Belum dikirim</option>
                <option value="completed" @selected($statusFilter === 'completed')>Selesai</option>
            </select>
        </div>
        <button class="clay-btn clay-btn-primary h-12 px-6 text-sm" type="submit">Terapkan filter</button>
        @if ($statusFilter !== '')
            <a class="clay-btn clay-btn-secondary h-12 px-5 text-sm" href="{{ route('history.index') }}">Hapus filter</a>
        @endif
    </form>

    <div class="space-y-4">
        @forelse ($sessions as $session)
            @php
                $isCompleted = $session->status === 'completed';
                $outcomeLabel = $outcomeLabels[$session->outcome_status] ?? 'Belum dikirim';
            @endphp
            <article class="glass-card glass-card-interactive flex flex-col gap-4 p-6 sm:flex-row sm:items-center sm:justify-between">
                <div class="min-w-0">
                    <p class="font-display text-lg font-extrabold text-[#1E293B]">{{ $session->started_at->format('d M Y, H:i') }}</p>
                    <p class="mt-1 text-sm text-[#475569]">Versi basis pengetahuan {{ $session->version->version }}</p>
                    <div class="mt-3 flex flex-wrap items-center gap-2.5">
                        <x-clay.badge :variant="$isCompleted ? 'success' : 'warning'">{{ $outcomeLabel }}</x-clay.badge>
                        <span class="text-xs font-medium text-[#475569]">{{ $session->answers_count }} jawaban tersimpan</span>
                        @if ($isCompleted)
                            <span class="text-xs font-medium text-[#475569]">{{ $session->positive_results_count }} indikasi positif</span>
                        @endif
                    </div>
                </div>
                @if ($isCompleted)
                    <a class="clay-btn clay-btn-primary h-12 shrink-0 px-5 text-sm" href="{{ route('consultations.result', $session) }}">
                        <span>Lihat hasil</span>
                        <x-clay.icon name="arrow-right" class="size-4" />
                    </a>
                @else
                    <a class="clay-btn clay-btn-secondary h-12 shrink-0 px-5 text-sm" href="{{ route('consultations.show', $session) }}">
                        <span>Lanjutkan konsultasi</span>
                        <x-clay.icon name="arrow-right" class="size-4" />
                    </a>
                @endif
            </article>
        @empty
            <x-clay.card variant="dense" padding="px-6 py-10 text-center">
                <h2 class="text-lg font-extrabold">Tidak ada konsultasi yang cocok</h2>
                <p class="mt-2 text-sm text-[#475569]">{{ $statusFilter === '' ? 'Konsultasi yang Anda mulai akan muncul di sini.' : 'Coba pilih status lain atau hapus filter.' }}</p>
                @if ($statusFilter !== '')
                    <a class="clay-btn clay-btn-secondary mt-5 px-5 text-sm text-[#0284C7]" href="{{ route('history.index') }}">Lihat semua konsultasi</a>
                @endif
            </x-clay.card>
        @endforelse
    </div>

    @if ($sessions->hasPages())
        <x-clay.card variant="dense" padding="px-5 py-4">{{ $sessions->links() }}</x-clay.card>
    @endif
</section>
@endsection
