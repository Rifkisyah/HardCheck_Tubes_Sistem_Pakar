@extends('layouts.app')

@section('title', 'HardCheck · Sistem Pakar Kerusakan Hardware')

@section('content')
<section class="grid items-center gap-10 py-6 sm:py-10 lg:grid-cols-[1.08fr_0.92fr] lg:gap-16 lg:py-16">
    <div class="max-w-2xl">
        <x-clay.badge variant="accent" class="bg-white/75 px-4 py-2 text-xs shadow-clayButtonSecondary backdrop-blur-xl">
            <span class="size-2 shrink-0 rounded-full bg-gradient-to-br from-[#38BDF8] to-[#0284C7]" aria-hidden="true"></span>
            <span>Panduan awal untuk gejala hardware</span>
        </x-clay.badge>

        <h1 class="mt-6 text-4xl font-extrabold leading-[1.1] tracking-tight sm:text-5xl lg:text-6xl">
            Pahami gejala komputer Anda <span class="clay-text-gradient">dengan lebih terarah.</span>
        </h1>

        <p class="mt-6 max-w-2xl text-base font-medium leading-relaxed text-[#475569] sm:text-lg">
            HardCheck menyusun indikasi awal dari gejala yang Anda amati, lalu menunjukkan alasan dan saran aman yang dapat dipertimbangkan.
        </p>

        <div class="mt-8 flex flex-col gap-4 sm:flex-row sm:flex-wrap">
            <a class="clay-btn clay-btn-primary h-14 w-full px-7 text-base sm:w-auto" href="{{ auth()->check() ? (auth()->user()->isAdmin() ? route('admin.dashboard') : route('dashboard')) : route('register') }}">
                <span>{{ auth()->check() ? 'Buka dashboard' : 'Mulai konsultasi' }}</span>
                <x-clay.icon name="arrow-right" class="size-4" />
            </a>
            @guest
                <a class="clay-btn clay-btn-secondary h-14 w-full px-7 text-base sm:w-auto" href="{{ route('login') }}">Masuk</a>
            @endguest
        </div>

        <div class="mt-7 flex max-w-2xl items-center gap-3 text-sm leading-relaxed text-[#475569]">
            <span class="clay-orb size-8 shrink-0 bg-gradient-to-br from-sky-400 to-blue-600" aria-hidden="true">
                <x-clay.icon name="info" class="size-4" />
            </span>
            <p>Hasil merupakan indikasi awal berdasarkan basis pengetahuan. Pemeriksaan langsung tetap diperlukan untuk memastikan kondisi perangkat.</p>
        </div>
    </div>

    <aside class="glass-card-deep rounded-[32px] p-6 sm:rounded-[40px] sm:p-9" aria-labelledby="flow-title">
        <div class="animate-clay-float-slow pointer-events-none absolute -right-10 -top-10 hidden size-36 rounded-full bg-gradient-to-br from-[#38BDF8]/30 to-[#0D9488]/25 blur-xl lg:block" aria-hidden="true"></div>
        <div class="relative z-10">
            <p class="font-display text-xs font-bold uppercase tracking-widest text-[#0284C7]">Cara kerja</p>
            <h2 id="flow-title" class="mt-2 text-2xl font-extrabold tracking-tight sm:text-3xl">Dari gejala ke indikasi</h2>
            <p class="mt-2 text-sm leading-relaxed text-[#475569]">Jawaban Anda membantu menyusun evidence yang bisa ditinjau kembali.</p>

            <ol class="mt-7 space-y-4">
                @foreach ([
                    ['Ceritakan gejalanya', 'Pilih kondisi yang benar-benar Anda amati.', 'from-sky-400 to-blue-600', 'search'],
                    ['Tentukan keyakinan', 'Jawab sesuai pengamatan atau pilih “Tidak Tahu”.', 'from-teal-400 to-teal-600', 'sliders'],
                    ['Tinjau hasilnya', 'Baca indikasi, bukti, dan saran dengan batasannya.', 'from-emerald-400 to-emerald-600', 'clipboard-check'],
                ] as [$title, $description, $orbGradient, $icon])
                    <li class="flex items-center gap-4 rounded-[22px] border border-white/80 bg-white/60 p-4 shadow-glassCard backdrop-blur-md">
                        <span class="clay-orb size-11 shrink-0 bg-gradient-to-br {{ $orbGradient }}" aria-hidden="true">
                            <x-clay.icon :name="$icon" class="size-5" />
                        </span>
                        <div class="min-w-0">
                            <h3 class="text-base font-bold text-[#1E293B]">{{ $title }}</h3>
                            <p class="mt-0.5 text-sm leading-relaxed text-[#475569]">{{ $description }}</p>
                        </div>
                    </li>
                @endforeach
            </ol>
        </div>
    </aside>
</section>
@endsection
