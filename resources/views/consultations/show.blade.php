@extends('layouts.app')

@section('title', 'Konsultasi · HardCheck')

@section('content')
<section class="mx-auto max-w-4xl space-y-7">
    <div>
        <a class="clay-btn clay-btn-secondary h-11 px-5 text-sm" href="{{ route('dashboard') }}">
            <x-clay.icon name="arrow-left" class="size-4" />
            <span>Kembali ke Dashboard</span>
        </a>
        <p class="font-display mt-5 text-xs font-bold uppercase tracking-widest text-[#0284C7]">Konsultasi · Versi {{ $session->version->version }}</p>
        <h1 class="mt-2 text-3xl font-extrabold tracking-tight sm:text-4xl">Gejala yang Anda amati</h1>
        <p class="mt-2 max-w-3xl leading-relaxed text-[#475569]">Pilih jawaban yang paling sesuai untuk gejala ini. Jika belum tahu atau tidak yakin, pilih jawaban netral (CF 0). Pertanyaan yang dilewati tidak dihitung sebagai bukti.</p>
    </div>

    @if ($symptoms->isEmpty())
        <x-clay.alert variant="warning">
            Belum ada gejala hardware aktif pada versi basis pengetahuan ini. Silakan kembali lagi nanti.
        </x-clay.alert>
    @else
        <form method="POST" action="{{ route('consultations.submit', $session) }}" class="space-y-6" data-consultation-wizard>
            @csrf

            <x-clay.card padding="p-5 sm:p-6" data-wizard-progress hidden>
                <div class="font-display flex items-center justify-between gap-3 text-sm font-bold text-[#1E293B]">
                    <p data-step-label aria-live="polite">Memuat konsultasi...</p>
                    <x-clay.badge variant="accent" data-progress-count></x-clay.badge>
                </div>
                <progress class="clay-progress mt-4" data-progress-bar aria-label="Kemajuan konsultasi" value="0" max="{{ $symptoms->count() + 1 }}"></progress>
            </x-clay.card>

            @foreach ($symptoms as $index => $symptom)
                @php
                    $oldAnswer = old("answers.{$symptom->id}");
                @endphp
                <fieldset class="glass-card p-6 sm:p-8" data-question-step="{{ $index }}">
                    <legend class="sr-only">Gejala {{ $index + 1 }}: {{ $symptom->question }}</legend>
                    <x-clay.badge variant="accent">{{ $symptom->code }} · Gejala {{ $index + 1 }} dari {{ $symptoms->count() }}</x-clay.badge>
                    <p class="font-display mt-4 text-xl font-extrabold leading-snug text-[#1E293B] sm:text-2xl" data-question-text>{{ $symptom->question }}</p>
                    @if ($symptom->explanation)
                        <p class="mt-2 text-sm leading-relaxed text-[#475569]">{{ $symptom->explanation }}</p>
                    @endif

                    <div class="mt-6 grid grid-cols-1 gap-3" role="radiogroup" aria-label="Tingkat keyakinan untuk {{ $symptom->question }}">
                        <label class="group relative flex min-h-14 cursor-pointer items-center justify-between gap-3 rounded-[20px] border border-white/70 bg-[#E5EEF5]/80 px-5 py-3.5 text-sm font-bold text-[#1E293B] shadow-clayPressed transition-all duration-200 hover:-translate-y-0.5 has-[:focus-visible]:ring-4 has-[:focus-visible]:ring-[#0284C7]/30 has-[:checked]:bg-white/95 has-[:checked]:text-[#1E293B] has-[:checked]:shadow-clayButtonSecondary">
                            <input
                                class="sr-only"
                                type="radio"
                                name="answers[{{ $symptom->id }}]"
                                value=""
                                data-answer-option
                                data-option-label="Lewati pertanyaan ini"
                                @checked($oldAnswer === null || $oldAnswer === '')
                            >
                            <span class="font-display">Lewati pertanyaan ini <span class="font-sans font-medium text-[#475569]">(tidak disimpan sebagai bukti)</span></span>
                            <span class="flex size-6 shrink-0 items-center justify-center rounded-full bg-white text-[#0284C7] opacity-0 shadow-clayButtonSecondary transition-opacity group-has-[:checked]:opacity-100" aria-hidden="true">
                                <x-clay.icon name="check" class="size-3.5" />
                            </span>
                        </label>

                        @foreach ($scaleOptions as $option)
                            @php
                                $optionLabel = $answerLabels[$option->id];
                            @endphp
                            <label class="group relative flex min-h-14 cursor-pointer items-center justify-between gap-3 rounded-[20px] border border-white/80 bg-white/70 px-5 py-3.5 text-sm font-bold text-[#1E293B] shadow-clayButtonSecondary backdrop-blur-md transition-all duration-200 hover:-translate-y-1 active:scale-[0.96] has-[:focus-visible]:ring-4 has-[:focus-visible]:ring-[#0284C7]/30 has-[:checked]:border-transparent has-[:checked]:bg-gradient-to-br has-[:checked]:from-[#38BDF8] has-[:checked]:to-[#0284C7] has-[:checked]:text-white has-[:checked]:shadow-clayButton">
                                <input
                                    class="sr-only"
                                    type="radio"
                                    name="answers[{{ $symptom->id }}]"
                                    value="{{ $option->id }}"
                                    data-answer-option
                                    data-option-label="{{ $optionLabel }}"
                                    @checked((string) $oldAnswer === (string) $option->id)
                                >
                                <span class="font-display">
                                    {{ $optionLabel }}
                                    @if ($option->is_unknown)
                                        <span class="mt-1 block font-sans text-xs font-medium text-[#475569]">Jawaban netral (CF 0), tidak menambah atau mengurangi indikasi.</span>
                                    @endif
                                </span>
                                <span class="flex size-6 shrink-0 items-center justify-center rounded-full bg-white/25 text-white opacity-0 transition-opacity group-has-[:checked]:opacity-100" aria-hidden="true">
                                    <x-clay.icon name="check" class="size-3.5" />
                                </span>
                            </label>
                        @endforeach
                    </div>
                </fieldset>
            @endforeach

            @error('answers')<x-clay.alert variant="danger" role="alert">{{ $message }}</x-clay.alert>@enderror
            @error('reviewed')<x-clay.alert variant="danger" role="alert">Tinjau kembali pilihan jawaban sebelum mengirim.</x-clay.alert>@enderror

            <section class="glass-card-dense space-y-5 p-6 sm:p-8" data-review-panel aria-labelledby="consultation-review-title">
                <div>
                    <h2 class="text-2xl font-extrabold tracking-tight" id="consultation-review-title" tabindex="-1">Tinjau jawaban Anda</h2>
                    <p class="mt-1 text-sm text-[#475569]" data-review-count aria-live="polite">Periksa pilihan sebelum konsultasi dihitung.</p>
                </div>

                <dl class="max-h-96 space-y-3 overflow-y-auto pr-1" data-review-list></dl>

                <div class="rounded-[20px] border border-[#38BDF8]/35 bg-[#0284C7]/8 p-5">
                    <label class="flex min-h-11 cursor-pointer items-center gap-3.5 text-sm leading-relaxed text-[#1E293B]">
                        <input class="size-5 shrink-0 rounded-lg border-0 bg-white text-[#0284C7] shadow-clayButtonSecondary focus:ring-[#0284C7]" type="checkbox" name="reviewed" value="1" required>
                        <span>Saya sudah meninjau pilihan di atas. Saya memahami hasil merupakan indikasi awal berdasarkan basis pengetahuan, bukan konfirmasi kerusakan fisik.</span>
                    </label>
                </div>
            </section>

            <nav class="flex flex-wrap items-center justify-between gap-3" aria-label="Navigasi pertanyaan konsultasi" data-wizard-navigation hidden>
                <button class="clay-btn clay-btn-secondary h-13 px-6 text-sm" type="button" data-previous-step>
                    <x-clay.icon name="arrow-left" class="size-4" />
                    <span>Kembali</span>
                </button>
                <button class="clay-btn clay-btn-primary h-13 px-7 text-sm" type="button" data-next-step>
                    <span>Lanjut</span>
                    <x-clay.icon name="arrow-right" class="size-4" />
                </button>
            </nav>

            <div class="flex flex-col-reverse gap-3 pt-2 sm:flex-row sm:flex-wrap sm:justify-between">
                <a class="clay-btn clay-btn-secondary h-13 px-6 text-sm" href="{{ route('dashboard') }}">
                    <x-clay.icon name="x" class="size-4" />
                    <span>Keluar tanpa menyimpan</span>
                </a>
                <button class="clay-btn clay-btn-primary h-13 px-7 text-base" type="submit" data-submit-consultation>
                    <x-clay.icon name="clipboard-check" class="size-5" />
                    <span>Hitung indikasi</span>
                </button>
            </div>
        </form>
    @endif
</section>
@endsection
