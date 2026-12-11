@extends('layouts.app')

@section('title', 'Hasil konsultasi · HardCheck')

@section('content')
<section class="mx-auto max-w-4xl space-y-7">
    <div>
        <a class="clay-btn clay-btn-secondary h-11 px-5 text-sm" href="{{ route('dashboard') }}">
            <x-clay.icon name="arrow-left" class="size-4" />
            <span>Kembali ke Dashboard</span>
        </a>
        <p class="font-display mt-5 text-xs font-bold uppercase tracking-widest text-[#0284C7]">Hasil pemeriksaan awal</p>
        <h1 class="mt-2 text-3xl font-extrabold tracking-tight sm:text-4xl">Kemungkinan masalah pada komputer</h1>
        <p class="mt-2 text-sm leading-relaxed text-[#475569]">Berikut kemungkinan yang sesuai dengan gejala pilihan Anda. Hasil ini merupakan panduan awal dan belum memastikan kondisi fisik perangkat.</p>
    </div>

    @if ($session->outcome_status === 'insufficient_information')
        <x-clay.alert variant="warning">
            <h2 class="text-lg font-extrabold text-amber-950">Informasi belum cukup</h2>
            <p class="mt-1.5 leading-relaxed text-amber-950">Gejala yang dipilih belum cukup mengarah pada kemungkinan masalah tertentu. Anda bisa mencoba lagi dengan memilih gejala yang paling sesuai dengan kondisi komputer.</p>
        </x-clay.alert>
    @elseif ($session->outcome_status === 'conflict')
        <x-clay.alert variant="warning">
            <h2 class="text-lg font-extrabold text-amber-950">Hasil belum dapat dipastikan</h2>
            <p class="mt-1.5 leading-relaxed text-amber-950">Beberapa gejala mengarah ke kesimpulan yang berbeda. Periksa perangkat bersama teknisi jika masalah masih terjadi.</p>
        </x-clay.alert>
    @endif

    <section class="glass-card p-6 sm:p-7" aria-labelledby="selected-symptoms-title">
        <h2 id="selected-symptoms-title" class="font-display text-lg font-extrabold text-[#1E293B]">Gejala yang Anda pilih</h2>
        @if ($session->answers->isEmpty())
            <p class="clay-recessed-panel mt-4 p-4 text-sm text-[#475569]">Anda belum memilih gejala.</p>
        @else
            <ul class="mt-4 space-y-3">
                @foreach ($session->answers as $answer)
                    <li class="clay-recessed-panel p-4 text-sm font-medium leading-relaxed text-[#1E293B]">{{ $answer->question_snapshot }}</li>
                @endforeach
            </ul>
        @endif
    </section>

    @if (in_array($session->forward_chaining_trace['format'] ?? null, ['symptom_rule_trace_v2', 'forward_chaining_trace_v3'], true))
        <section class="grid gap-5 md:grid-cols-2" aria-label="Temuan dari gejala pilihan">
            <article class="rounded-[24px] border border-sky-200/80 bg-sky-50/80 p-6 shadow-glassCard">
                <h2 class="font-display text-lg font-extrabold text-[#1E293B]">Temuan baru</h2>
                @if ($session->forward_chaining_trace['new_facts'] === [])
                    <p class="mt-3 text-sm leading-relaxed text-[#475569]">Belum ada gejala tambahan yang dapat disimpulkan dari pilihan Anda.</p>
                @else
                    <ul class="mt-3 space-y-2">
                        @foreach ($session->forward_chaining_trace['new_facts'] as $fact)
                            <li class="rounded-xl bg-white/80 p-3 text-sm font-semibold text-[#1E293B]">{{ $fact['label'] }}</li>
                        @endforeach
                    </ul>
                @endif
            </article>

            <article class="rounded-[24px] border border-amber-200/80 bg-amber-50/80 p-6 shadow-glassCard">
                <h2 class="font-display text-lg font-extrabold text-[#1E293B]">Bagaimana temuan ini didapat</h2>
                @if ($session->forward_chaining_trace['process_steps'] === [])
                    <p class="mt-3 text-sm leading-relaxed text-[#475569]">Belum ditemukan gejala tambahan dari gejala yang Anda pilih.</p>
                @else
                    <ol class="mt-3 space-y-2 text-sm leading-relaxed text-[#334155]">
                        @foreach ($session->forward_chaining_trace['process_steps'] as $step)
                            <li class="rounded-xl bg-white/80 p-3">
                                @if (($session->forward_chaining_trace['format'] ?? null) === 'forward_chaining_trace_v3')
                                    Gejala {{ $step['from'] }} membantu menyimpulkan gejala “{{ $step['to'] }}”.
                                @else
                                    Gejala “{{ $step['from'] }}” mengarah pada kemungkinan {{ $step['to'] }}.
                                @endif
                            </li>
                        @endforeach
                    </ol>
                @endif
            </article>
        </section>
    @endif

    @php
        $positiveResults = $session->results->where('result_status', 'positive')->values();
    @endphp
    @if ($positiveResults->isNotEmpty())
        <section class="glass-card space-y-4 p-6 sm:p-7" aria-labelledby="diagnosis-results-title">
            <div>
                <h2 id="diagnosis-results-title" class="font-display text-xl font-extrabold text-[#1E293B]">Kemungkinan masalah</h2>
                <p class="mt-1 text-sm text-[#64748B]">Urutan dimulai dari kemungkinan yang paling didukung gejala pilihan Anda.</p>
            </div>
            <div class="max-h-[30rem] space-y-4 overflow-y-auto overscroll-contain rounded-[22px] border border-white/70 bg-slate-100/40 p-3 sm:max-h-[38rem] sm:p-4" tabindex="0" aria-label="Daftar kemungkinan masalah yang dapat digulir">
                @foreach ($positiveResults as $result)
                    @php
                        $indicationScore = (int) round(max(0, min(1, (float) $result->cf_final)) * 100);
                    @endphp
                    <article class="glass-card p-6 sm:p-8">
                        <div class="flex flex-wrap items-start justify-between gap-4">
                            <div>
                                <x-clay.badge variant="accent">{{ $result->rank === 1 ? 'Kemungkinan utama' : 'Kemungkinan lain' }}</x-clay.badge>
                                <h3 class="mt-3 text-2xl font-extrabold tracking-tight">{{ $result->damage_snapshot }}</h3>
                            </div>
                            <div class="min-w-28 rounded-[20px] border border-sky-100 bg-sky-50/80 px-4 py-3 text-center">
                                <p class="text-xs font-semibold text-[#475569]">Kekuatan indikasi</p>
                                <p class="mt-1 font-display text-2xl font-extrabold text-[#0369A1]">{{ $indicationScore }}<span class="text-sm font-bold text-[#475569]">/100</span></p>
                            </div>
                        </div>

                        <div class="mt-4 h-2.5 overflow-hidden rounded-full bg-slate-200" role="progressbar" aria-label="Kekuatan indikasi {{ $indicationScore }} dari 100" aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ $indicationScore }}">
                            <div class="h-full rounded-full bg-gradient-to-r from-sky-400 to-sky-700" style="width: {{ $indicationScore }}%"></div>
                        </div>
                        <p class="mt-2 text-xs leading-relaxed text-[#64748B]">Nilai lebih tinggi berarti gejala yang dipilih lebih mendukung kemungkinan ini. Nilai ini bukan persentase peluang atau jaminan kerusakan.</p>

                        @if ($result->solutionSnapshots->isNotEmpty())
                            <div class="mt-6">
                                <h4 class="text-lg font-extrabold text-[#1E293B]">Langkah aman yang dapat dipertimbangkan</h4>
                                <ul class="mt-3 space-y-3">
                                    @foreach ($result->solutionSnapshots as $solution)
                                        <li class="flex items-start gap-3 rounded-[22px] border border-emerald-200/80 bg-emerald-50/75 p-5 shadow-glassCard backdrop-blur-md">
                                            <span class="clay-orb mt-0.5 size-8 shrink-0 bg-gradient-to-br from-emerald-400 to-emerald-600" aria-hidden="true">
                                                <x-clay.icon name="check" class="size-4" />
                                            </span>
                                            <div>
                                                <p class="font-display font-bold text-emerald-950">{{ $solution->title_snapshot }}</p>
                                                <p class="mt-1 text-sm leading-relaxed text-emerald-900">{{ $solution->instructions_snapshot }}</p>
                                            </div>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @else
                            <p class="mt-6 rounded-[18px] border border-sky-100 bg-sky-50/75 p-4 text-sm leading-relaxed text-[#475569]">Belum ada panduan aman yang tersimpan untuk konsultasi ini.</p>
                        @endif
                    </article>
                @endforeach
            </div>
        </section>
    @endif

    @if ($session->results->where('result_status', 'conflict')->isNotEmpty())
        <x-clay.alert variant="warning">
            <h2 class="font-extrabold text-amber-950">Beberapa kemungkinan belum dapat dipastikan</h2>
            <ul class="mt-2 list-disc space-y-1 pl-5 text-sm text-amber-950">
                @foreach ($session->results->where('result_status', 'conflict') as $result)
                    <li>{{ $result->damage_snapshot }}</li>
                @endforeach
            </ul>
        </x-clay.alert>
    @endif

    <x-clay.alert variant="info">
        Jika gejala menetap, minta pemeriksaan langsung dari teknisi kompeten. Jangan membuka unit PSU, melakukan jumper, atau menyentuh rangkaian hidup.
    </x-clay.alert>
</section>
@endsection
