@extends('layouts.app')

@section('title', 'Konsultasi · HardCheck')

@section('content')
<section class="mx-auto max-w-4xl space-y-7">
    <div>
        <a class="clay-btn clay-btn-secondary h-11 px-5 text-sm" href="{{ route('dashboard') }}">
            <x-clay.icon name="arrow-left" class="size-4" />
            <span>Kembali ke Dashboard</span>
        </a>
        <p class="font-display mt-5 text-xs font-bold uppercase tracking-widest text-[#0284C7]">Konsultasi komputer</p>
        <h1 class="mt-2 text-3xl font-extrabold tracking-tight sm:text-4xl">Pilih gejala yang Anda alami</h1>
        <p class="mt-2 max-w-3xl leading-relaxed text-[#475569]">Centang gejala yang Anda alami, lalu pilih seberapa yakin Anda mengalaminya. Pilihan ini membantu kami menilai setiap gejala dengan lebih sesuai.</p>
    </div>

    @if ($symptoms->isEmpty())
        <x-clay.alert variant="warning">
            Daftar gejala belum tersedia. Silakan coba lagi nanti.
        </x-clay.alert>
    @else
        <form method="POST" action="{{ route('consultations.submit', $session) }}" class="space-y-6" data-symptom-selection>
            @csrf

            <div class="glass-card space-y-3 p-5 sm:p-7" aria-labelledby="symptom-selection-title">
                <div class="flex flex-wrap items-end justify-between gap-3">
                    <div>
                        <h2 id="symptom-selection-title" class="font-display text-xl font-extrabold text-[#1E293B]">Gejala yang diamati</h2>
                        <p class="mt-1 text-sm text-[#475569]">Setelah dicentang, tiap gejala akan membuka pilihan tingkat pengalaman.</p>
                    </div>
                    <x-clay.badge variant="accent"><span data-selected-count>0</span> dipilih</x-clay.badge>
                </div>

                <div class="space-y-3 pt-2">
                    <label class="sr-only" for="symptom-search">Cari gejala</label>
                    <input
                        class="clay-input w-full"
                        id="symptom-search"
                        type="search"
                        placeholder="Cari gejala, misalnya komputer lambat"
                        autocomplete="off"
                        aria-controls="symptom-options"
                        data-symptom-search
                    >
                    <p class="text-xs text-[#64748B]" data-symptom-match-count>{{ $symptoms->count() }} gejala tersedia</p>
                    <div class="max-h-[26rem] overflow-y-auto overscroll-contain rounded-[22px] border border-white/70 bg-slate-100/40 p-2 sm:max-h-[32rem]" tabindex="0" aria-label="Daftar gejala yang dapat digulir">
                        <fieldset id="symptom-options" class="grid grid-cols-1 gap-3">
                            <legend class="sr-only">Pilih gejala yang Anda alami</legend>
                            @php($previousSelectedSymptomIds = array_values(array_map('strval', array_filter((array) old('selected_symptoms', []), 'is_scalar'))))
                            @php($previousAnswers = (array) old('answers', []))
                            @foreach ($symptoms as $symptom)
                                @php($isSymptomSelected = in_array((string) $symptom->id, $previousSelectedSymptomIds, true))
                                @php($previousSelectionOrder = array_search((string) $symptom->id, $previousSelectedSymptomIds, true))
                                @php($previousAnswerId = $previousAnswers[$symptom->id] ?? null)
                                <div class="space-y-2" data-symptom-option-item data-original-order="{{ $loop->index }}" @if ($isSymptomSelected) data-selected-order="{{ $previousSelectionOrder }}" @endif>
                                    <label class="group relative flex min-h-16 cursor-pointer items-start gap-3.5 rounded-[20px] border border-white/80 bg-white/75 px-4 py-4 text-sm shadow-clayButtonSecondary backdrop-blur-md transition-all hover:-translate-y-0.5 has-[:focus-visible]:ring-4 has-[:focus-visible]:ring-[#0284C7]/30 has-[:checked]:border-[#38BDF8]/70 has-[:checked]:bg-sky-50/90" data-symptom-option-label>
                                        <input
                                            class="mt-0.5 size-5 shrink-0 rounded-md border-slate-300 text-[#0284C7] shadow-sm focus:ring-[#0284C7]"
                                            type="checkbox"
                                            name="selected_symptoms[]"
                                            value="{{ $symptom->id }}"
                                            data-symptom-option
                                            data-symptom-code="{{ $symptom->code }}"
                                            data-symptom-question="{{ $symptomPresenter->label($symptom->code, $symptom->question) }}"
                                            data-symptom-explanation="{{ $symptom->explanation }}"
                                            @checked($isSymptomSelected)
                                        >
                                        <span>
                                            <span class="font-display block font-bold text-[#1E293B]">{{ $symptomPresenter->label($symptom->code, $symptom->question) }}</span>
                                            @if ($symptom->explanation)
                                                <span class="mt-1 block leading-relaxed text-[#475569]">{{ $symptom->explanation }}</span>
                                            @endif
                                        </span>
                                    </label>

                                    <div class="{{ $isSymptomSelected ? '' : 'hidden' }} rounded-[20px] border border-[#38BDF8]/35 bg-sky-50/75 p-4 sm:ml-8 sm:p-5" data-confidence-card>
                                        <fieldset>
                                            <legend class="font-display text-sm font-bold text-[#1E293B]">Seberapa yakin Anda mengalami gejala ini?</legend>
                                            <p class="mt-1 text-xs leading-relaxed text-[#475569]">Pilih jawaban yang paling sesuai dengan pengalaman Anda.</p>
                                            <div class="mt-3 grid grid-cols-1 gap-2">
                                                @foreach ($answerScaleOptions as $answerOption)
                                                    <label class="flex min-h-11 cursor-pointer items-center gap-3 rounded-[16px] border border-white/90 bg-white/85 px-3 py-2.5 text-sm font-medium text-[#1E293B] shadow-sm transition has-[:checked]:border-[#38BDF8] has-[:checked]:bg-white has-[:checked]:ring-2 has-[:checked]:ring-[#38BDF8]/25 has-[:focus-visible]:ring-4 has-[:focus-visible]:ring-[#0284C7]/25">
                                                        <input
                                                            class="size-4 shrink-0 border-slate-300 text-[#0284C7] focus:ring-[#0284C7]"
                                                            type="radio"
                                                            name="answers[{{ $symptom->id }}]"
                                                            value="{{ $answerOption->id }}"
                                                            data-answer-option
                                                            data-answer-label="{{ $answerScaleLabel->display($answerOption) }}"
                                                            @checked(is_scalar($previousAnswerId) && (string) $previousAnswerId === (string) $answerOption->id)
                                                            @disabled(! $isSymptomSelected)
                                                        >
                                                        <span>{{ $answerScaleLabel->display($answerOption) }}</span>
                                                    </label>
                                                @endforeach
                                            </div>
                                        </fieldset>
                                        @error('answers.'.$symptom->id)
                                            <p class="mt-3 text-sm font-medium text-rose-700" role="alert">Pilih tingkat pengalaman untuk gejala ini.</p>
                                        @enderror
                                    </div>
                                </div>
                            @endforeach
                        </fieldset>
                        <p class="hidden p-4 text-sm text-[#64748B]" data-symptom-no-match>Tidak ada gejala yang cocok. Coba kata pencarian lain.</p>
                    </div>
                </div>
            </div>

            @foreach ($errors->getMessages() as $field => $messages)
                @if (str_starts_with($field, 'selected_symptoms') || $field === 'answers')
                    <x-clay.alert variant="danger" role="alert">{{ $messages[0] }}</x-clay.alert>
                @endif
            @endforeach
            @error('reviewed')<x-clay.alert variant="danger" role="alert">Tinjau kembali gejala yang dipilih sebelum mengirim.</x-clay.alert>@enderror

            <section class="glass-card-dense space-y-5 p-6 sm:p-8" aria-labelledby="consultation-review-title">
                <div>
                    <h2 class="text-2xl font-extrabold tracking-tight" id="consultation-review-title">Periksa pilihan Anda</h2>
                    <p class="mt-1 text-sm text-[#475569]" data-selection-summary aria-live="polite">Belum ada gejala yang dipilih.</p>
                </div>
                <ul class="max-h-72 space-y-2 overflow-y-auto pr-1" data-selected-list>
                    <li class="clay-recessed-panel p-4 text-sm text-[#475569]">Gejala yang Anda pilih akan dicatat untuk hasil konsultasi.</li>
                </ul>
                <div class="rounded-[20px] border border-[#38BDF8]/35 bg-[#0284C7]/8 p-5">
                    <label class="flex min-h-11 cursor-pointer items-center gap-3.5 text-sm leading-relaxed text-[#1E293B]">
                        <input class="size-5 shrink-0 rounded-lg border-0 bg-white text-[#0284C7] shadow-clayButtonSecondary focus:ring-[#0284C7]" type="checkbox" name="reviewed" value="1" required>
                        <span>Saya sudah memastikan pilihan sesuai gejala yang saya alami. Saya memahami hasil hanya panduan awal.</span>
                    </label>
                </div>
            </section>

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
