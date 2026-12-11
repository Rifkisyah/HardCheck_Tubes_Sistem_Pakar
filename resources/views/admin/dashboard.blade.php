@extends('layouts.app')

@section('title', 'Admin · HardCheck')

@section('content')
<section class="space-y-8">
    <div class="max-w-3xl">
        <p class="font-display text-xs font-bold uppercase tracking-widest text-[#0284C7]">Administrasi</p>
        <h1 class="mt-2 text-3xl font-extrabold tracking-tight sm:text-4xl">Dashboard admin</h1>
        <p class="mt-3 leading-relaxed text-[#475569]">Kelola komponen komputer, daftar kerusakan, dan gejala yang digunakan saat konsultasi.</p>
    </div>

    <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4" aria-label="Ringkasan katalog">
        @foreach ([
            ['Komponen aktif', $componentCount, 'cpu', 'from-sky-400 to-blue-600'],
            ['Kerusakan aktif', $damageCount, 'alert-triangle', 'from-amber-400 to-orange-500'],
            ['Gejala aktif', $symptomCount, 'activity', 'from-teal-400 to-teal-600'],
            ['Hubungan gejala', $ruleCount, 'sliders', 'from-emerald-400 to-emerald-600'],
        ] as [$label, $count, $icon, $gradient])
            <x-clay.card class="p-5">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <p class="font-display text-sm font-bold text-[#475569]">{{ $label }}</p>
                        <p class="font-display mt-2 text-3xl font-extrabold tracking-tight text-[#1E293B]">{{ number_format($count, 0, ',', '.') }}</p>
                    </div>
                    <span class="clay-orb size-11 bg-gradient-to-br {{ $gradient }}" aria-hidden="true">
                        <x-clay.icon :name="$icon" class="size-5" />
                    </span>
                </div>
            </x-clay.card>
        @endforeach
    </section>

    <section class="grid gap-4 lg:grid-cols-2 2xl:grid-cols-5" aria-label="Modul pengelolaan data">
        @foreach ([
            ['Komponen', 'Kelola daftar bagian komputer.', 'cpu', 'admin.components.index'],
            ['Kerusakan', 'Kelola kerusakan dan gejala terkait.', 'alert-triangle', 'admin.damages.index'],
            ['Gejala', 'Kelola daftar gejala yang dapat dipilih.', 'activity', 'admin.symptoms.index'],
            ['Aturan gejala', 'Atur gejala yang dapat disimpulkan otomatis.', 'sliders', 'admin.forward-rules.index'],
            ['Solusi', 'Isi dan kelola panduan untuk setiap kerusakan.', 'check', 'admin.solutions.index'],
        ] as [$title, $description, $icon, $routeName])
            <x-clay.card class="flex h-full flex-col p-5">
                <span class="clay-orb size-11 bg-gradient-to-br from-sky-400 to-blue-600" aria-hidden="true">
                    <x-clay.icon :name="$icon" class="size-5" />
                </span>
                <h2 class="font-display mt-4 text-lg font-extrabold">{{ $title }}</h2>
                <p class="mt-1 flex-1 text-sm leading-relaxed text-[#475569]">{{ $description }}</p>
                <a class="clay-btn clay-btn-secondary mt-4 h-11 justify-between px-4 text-sm" href="{{ route($routeName) }}">
                    <span>Buka modul</span>
                    <x-clay.icon name="arrow-right" class="size-4" />
                </a>
            </x-clay.card>
        @endforeach
    </section>

    <section class="grid gap-4 sm:grid-cols-2" aria-label="Pengelolaan lain">
        <x-clay.card class="p-5">
            <h2 class="font-display text-lg font-extrabold">Akun user</h2>
            <p class="mt-1 text-sm text-[#475569]">{{ number_format($userCount, 0, ',', '.') }} akun user · {{ number_format($sessionCount, 0, ',', '.') }} sesi konsultasi</p>
            <a class="clay-btn clay-btn-secondary mt-4 h-11 px-4 text-sm" href="{{ route('admin.users.index') }}">Kelola akun</a>
        </x-clay.card>
        <x-clay.alert variant="info">
            Hasil konsultasi merupakan indikasi awal. Untuk pemeriksaan bagian dalam komputer, mintalah bantuan teknisi.
        </x-clay.alert>
    </section>
</section>
@endsection
