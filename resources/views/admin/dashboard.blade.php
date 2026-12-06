@extends('layouts.app')

@section('title', 'Admin · HardCheck')

@section('content')
<section class="space-y-8">
    <div class="max-w-3xl">
        <p class="font-display text-xs font-bold uppercase tracking-widest text-[#0284C7]">Administrasi</p>
        <h1 class="mt-2 text-3xl font-extrabold tracking-tight sm:text-4xl">Dashboard admin</h1>
        <p class="mt-3 leading-relaxed text-[#475569]">Pantau basis pengetahuan dan lanjutkan pekerjaan yang perlu ditinjau. Setiap perubahan harus bersumber, tervalidasi, dan dapat diaudit.</p>
    </div>

    <section class="grid gap-5 sm:grid-cols-3" aria-label="Ringkasan sistem">
        <x-clay.card class="p-6">
            <div class="flex items-center justify-between gap-4">
                <div>
                    <p class="font-display text-sm font-bold text-[#475569]">Akun user</p>
                    <p class="font-display mt-2 text-4xl font-extrabold tracking-tight text-[#1E293B]">{{ number_format($userCount, 0, ',', '.') }}</p>
                </div>
                <span class="clay-orb animate-clay-breathe size-12 bg-gradient-to-br from-sky-400 to-blue-600 hover:scale-110" aria-hidden="true">
                    <x-clay.icon name="users" class="size-5" />
                </span>
            </div>
        </x-clay.card>
        <x-clay.card class="p-6">
            <div class="flex items-center justify-between gap-4">
                <div>
                    <p class="font-display text-sm font-bold text-[#475569]">Sesi konsultasi</p>
                    <p class="font-display mt-2 text-4xl font-extrabold tracking-tight text-[#1E293B]">{{ number_format($sessionCount, 0, ',', '.') }}</p>
                </div>
                <span class="clay-orb animate-clay-breathe animation-delay-2000 size-12 bg-gradient-to-br from-teal-400 to-teal-600 hover:scale-110" aria-hidden="true">
                    <x-clay.icon name="activity" class="size-5" />
                </span>
            </div>
        </x-clay.card>
        <x-clay.card class="p-6">
            <div class="flex items-center justify-between gap-4">
                <div class="min-w-0">
                    <p class="font-display text-sm font-bold text-[#475569]">Basis pengetahuan aktif</p>
                    <p class="font-display mt-2 truncate text-2xl font-extrabold tracking-tight text-[#1E293B]">{{ $activeVersion?->version ?? 'Belum diterbitkan' }}</p>
                </div>
                <span class="clay-orb animate-clay-breathe animation-delay-4000 size-12 shrink-0 bg-gradient-to-br from-emerald-400 to-emerald-600 hover:scale-110" aria-hidden="true">
                    <x-clay.icon name="database" class="size-5" />
                </span>
            </div>
        </x-clay.card>
    </section>

    @if ($draftVersion)
        <section class="glass-card p-6 sm:p-8" aria-labelledby="draft-review-title">
            <div class="flex flex-wrap items-center justify-between gap-5">
                <div class="max-w-2xl">
                    <x-clay.badge variant="accent">Draft perlu ditinjau</x-clay.badge>
                    <h2 id="draft-review-title" class="mt-3 text-2xl font-extrabold tracking-tight sm:text-3xl">Versi {{ $draftVersion->version }}</h2>
                    <p class="mt-2 leading-relaxed text-[#475569]">{{ $draftVersion->knowledge_rules_count }} aturan · {{ $draftVersion->answer_scale_options_count }}/9 opsi jawaban. Tinjau hasil validasi sebelum menerbitkan.</p>
                </div>
                <div class="flex flex-wrap items-center gap-3">
                    <a class="clay-btn clay-btn-secondary h-12 px-5 text-sm" href="{{ route('admin.knowledge.rules.index', $draftVersion) }}">
                        <x-clay.icon name="sliders" class="size-4" />
                        <span>Kelola aturan</span>
                    </a>
                    <a class="clay-btn clay-btn-primary h-12 px-6 text-sm" href="{{ route('admin.knowledge.review', $draftVersion) }}">
                        <span>Review draft</span>
                        <x-clay.icon name="arrow-right" class="size-4" />
                    </a>
                </div>
            </div>
            @unless ($activeVersion)
                <p class="clay-recessed-panel font-display mt-5 p-4 text-sm font-bold text-[#1E293B]">Konsultasi baru belum tersedia sampai draft ini diterbitkan.</p>
            @endunless
        </section>
    @elseif (! $activeVersion)
        <x-clay.alert variant="warning" aria-labelledby="knowledge-empty-title">
            <h2 id="knowledge-empty-title" class="text-lg font-extrabold text-amber-950">Belum ada basis pengetahuan</h2>
            <p class="mt-1.5 max-w-2xl leading-relaxed text-amber-950">Buat draft awal, lengkapi aturan dan sumbernya, lalu tinjau sebelum diterbitkan.</p>
            <a class="clay-btn clay-btn-primary mt-4 h-12 px-5 text-sm" href="{{ route('admin.knowledge.index') }}">
                <span>Siapkan basis pengetahuan</span>
                <x-clay.icon name="arrow-right" class="size-4" />
            </a>
        </x-clay.alert>
    @endif

    <x-clay.alert variant="info">
        Saran tindakan yang belum ditinjau tidak boleh diterbitkan. Instruksi jumper PSU dinonaktifkan dan tidak ditampilkan kepada pengguna.
    </x-clay.alert>

    <section aria-labelledby="admin-actions-title" class="space-y-4">
        <div>
            <h2 id="admin-actions-title" class="text-2xl font-extrabold tracking-tight">Kelola aplikasi</h2>
            <p class="mt-1 text-sm text-[#475569]">Pilih area yang ingin Anda periksa atau perbarui.</p>
        </div>
        <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
            @foreach ([
                ['Basis pengetahuan', 'Buat draft dan terbitkan setelah validasi.', route('admin.knowledge.index'), 'from-sky-400 to-blue-600', 'book-open'],
                ['Sumber pengetahuan', 'Kelola metadata dan provenance aturan.', route('admin.sources.index'), 'from-teal-400 to-teal-600', 'file-text'],
                ['Katalog hardware', 'Kelola komponen, hipotesis, dan gejala.', route('admin.catalog.index'), 'from-cyan-400 to-sky-600', 'cpu'],
                ['Audit perubahan', 'Periksa jejak perubahan basis pengetahuan.', route('admin.audit.index'), 'from-amber-400 to-amber-600', 'history'],
                ['Akun dan role', 'Kelola akses dengan alasan dan jejak audit.', route('admin.users.index'), 'from-emerald-400 to-emerald-600', 'users'],
            ] as [$title, $description, $url, $orbGradient, $icon])
                <a class="glass-card glass-card-interactive group block p-6" href="{{ $url }}">
                    <div class="flex items-center gap-4">
                        <span class="clay-orb size-12 shrink-0 bg-gradient-to-br {{ $orbGradient }} group-hover:scale-110" aria-hidden="true">
                            <x-clay.icon :name="$icon" class="size-5" />
                        </span>
                        <div class="min-w-0">
                            <p class="font-display inline-flex items-center gap-1.5 text-lg font-extrabold leading-tight text-[#1E293B]">
                                <span>{{ $title }}</span>
                                <x-clay.icon name="arrow-right" class="size-4 text-[#0284C7] transition-transform group-hover:translate-x-1" />
                            </p>
                            <p class="mt-1 text-sm leading-relaxed text-[#475569]">{{ $description }}</p>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    </section>
</section>
@endsection
