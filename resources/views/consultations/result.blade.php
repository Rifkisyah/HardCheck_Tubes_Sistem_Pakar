@extends('layouts.app')

@section('title', 'Hasil konsultasi · HardCheck')

@section('content')
<section class="mx-auto max-w-4xl space-y-7">
    <div>
        <a class="clay-btn clay-btn-secondary h-11 px-5 text-sm" href="{{ route('dashboard') }}">
            <x-clay.icon name="arrow-left" class="size-4" />
            <span>Kembali ke Dashboard</span>
        </a>
        <p class="font-display mt-5 text-xs font-bold uppercase tracking-widest text-[#0284C7]">Hasil konsultasi · Versi {{ $session->version->version }}</p>
        <h1 class="mt-2 text-3xl font-extrabold tracking-tight sm:text-4xl">Indikasi berdasarkan gejala</h1>
        <p class="mt-2 text-sm leading-relaxed text-[#475569]">Skor menunjukkan tingkat keyakinan sistem (CF) berdasarkan aturan dan jawaban Anda. Hasil ini bukan konfirmasi kondisi fisik perangkat.</p>
    </div>

    @if ($session->outcome_status === 'insufficient_information')
        <x-clay.alert variant="warning">
            <h2 class="text-lg font-extrabold text-amber-950">Informasi belum cukup</h2>
            <p class="mt-1.5 leading-relaxed text-amber-950">Informasi belum cukup untuk menyusun indikasi. Belum ada bukti yang dapat membentuk indikasi positif; Anda dapat melakukan konsultasi baru dengan menjawab gejala yang diamati.</p>
        </x-clay.alert>
    @elseif ($session->outcome_status === 'conflict')
        <x-clay.alert variant="warning">
            <h2 class="text-lg font-extrabold text-amber-950">Bukti saling bertentangan</h2>
            <p class="mt-1.5 leading-relaxed text-amber-950">Untuk setidaknya satu hipotesis, bukti positif dan negatif mencapai konflik penuh. Sistem tidak menetapkan angka untuk konflik tersebut.</p>
        </x-clay.alert>
    @endif

    <details class="glass-card p-6 sm:p-7">
        <summary class="font-display flex cursor-pointer list-none items-center justify-between gap-3 font-extrabold text-[#1E293B]">
            <span>Jawaban yang dicatat · {{ $session->answers->count() }}</span>
            <x-clay.icon name="chevron-down" class="size-4 text-[#475569]" />
        </summary>
        <p class="mt-3 text-sm leading-relaxed text-[#475569]">Bagian ini menampilkan snapshot input saat konsultasi dikirim. Pilihan netral 0 tetap tercatat tetapi tidak menambah evidence; pertanyaan yang dilewati tidak disimpan.</p>
        @if ($session->answers->isEmpty())
            <p class="clay-recessed-panel mt-4 p-4 text-sm text-[#475569]">Tidak ada jawaban yang dipilih pada konsultasi ini.</p>
        @else
            <ol class="mt-4 space-y-3">
                @foreach ($session->answers as $answer)
                    <li class="clay-recessed-panel p-4">
                        <p class="font-display font-bold text-[#1E293B]">{{ $answer->question_snapshot }}</p>
                        <div class="mt-2.5 flex flex-wrap items-center gap-2.5 text-sm">
                            <x-clay.badge variant="neutral" class="bg-white/90 shadow-clayButtonSecondary">{{ $answer->label_snapshot }}</x-clay.badge>
                            <span class="font-medium text-[#475569]">CF pengguna {{ number_format((float) $answer->cf_user, 1, ',', '.') }}</span>
                            @if ((float) $answer->cf_user === 0.0)
                                <x-clay.badge variant="info">Netral · tidak menjadi evidence</x-clay.badge>
                            @endif
                        </div>
                    </li>
                @endforeach
            </ol>
        @endif
    </details>

    @foreach ($session->results->where('result_status', 'positive') as $result)
        <article class="glass-card p-6 sm:p-8">
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div>
                    <x-clay.badge variant="accent">Indikasi #{{ $result->rank }}</x-clay.badge>
                    <h2 class="mt-3 text-2xl font-extrabold tracking-tight">{{ $result->damage_snapshot }}</h2>
                    <p class="mt-1.5 text-sm text-[#475569]">Tingkat keyakinan sistem (CF)</p>
                </div>
                <div class="rounded-[22px] bg-gradient-to-br from-[#38BDF8] to-[#0284C7] px-5 py-3 text-right text-white shadow-clayButton">
                    <p class="font-display text-xs font-bold uppercase tracking-wider text-white/85">Nilai CF</p>
                    <p class="font-display text-2xl font-extrabold tracking-tight">{{ number_format((float) $result->cf_final, 5, ',', '.') }}</p>
                </div>
            </div>

            <details class="clay-recessed-panel mt-6 p-5">
                <summary class="font-display flex cursor-pointer list-none items-center justify-between gap-3 font-bold text-[#1E293B]">
                    <span>Lihat bukti dan langkah perhitungan</span>
                    <x-clay.icon name="chevron-down" class="size-4 text-[#475569]" />
                </summary>
                <ol class="mt-4 space-y-3">
                    @foreach ($result->evidence as $evidence)
                        <li class="rounded-[18px] border border-white/80 bg-white/80 p-4 text-sm leading-relaxed shadow-clayButtonSecondary backdrop-blur-md">
                            <p class="font-display font-bold text-[#1E293B]">{{ $evidence->symptom_snapshot }}</p>
                            <p class="mt-1 text-[#475569]">CF pengguna {{ number_format((float) $evidence->cf_user, 1, ',', '.') }} × CF pakar {{ number_format((float) $evidence->cf_expert, 5, ',', '.') }} = evidence {{ number_format((float) $evidence->cf_evidence, 5, ',', '.') }}.</p>
                            <p class="mt-1 text-[#475569]">Gabungan: {{ $evidence->combined_before === null ? '0 (awal)' : number_format((float) $evidence->combined_before, 5, ',', '.') }} → {{ $evidence->combined_after === null ? 'konflik' : number_format((float) $evidence->combined_after, 5, ',', '.') }}. Sumber: {{ $evidence->source_snapshot }}</p>
                        </li>
                    @endforeach
                </ol>
            </details>

            @if ($result->solutionSnapshots->isNotEmpty())
                <div class="mt-6">
                    <h3 class="text-lg font-extrabold text-[#1E293B]">Langkah aman yang dapat dipertimbangkan</h3>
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
            @endif
        </article>
    @endforeach

    @if ($session->results->where('result_status', 'conflict')->isNotEmpty())
        <x-clay.alert variant="warning">
            <h2 class="font-extrabold text-amber-950">Hipotesis dengan konflik</h2>
            <ul class="mt-2 list-disc space-y-1 pl-5 text-sm text-amber-950">
                @foreach ($session->results->where('result_status', 'conflict') as $result)
                    <li>{{ $result->damage_snapshot }}: CF tidak ditetapkan karena bukti berlawanan penuh.</li>
                @endforeach
            </ul>
        </x-clay.alert>
    @endif

    <x-clay.alert variant="info">
        Jika gejala menetap, minta pemeriksaan langsung dari teknisi kompeten. Jangan membuka unit PSU, melakukan jumper, atau menyentuh rangkaian hidup.
    </x-clay.alert>
</section>
@endsection
