@extends('layouts.app')

@section('title', 'Basis Pengetahuan · Admin')

@section('content')
<section class="space-y-7">
    <div>
        <a class="clay-btn clay-btn-secondary h-11 px-5 text-sm" href="{{ route('admin.dashboard') }}">
            <x-clay.icon name="arrow-left" class="size-4" />
            <span>Kembali ke Dashboard admin</span>
        </a>
        <h1 class="mt-5 text-3xl font-extrabold tracking-tight sm:text-4xl">Basis pengetahuan</h1>
        <p class="mt-2 max-w-3xl leading-relaxed text-[#475569]">Setiap konsultasi baru memakai versi published. Versi lama tetap disimpan untuk menjelaskan hasil historis.</p>
    </div>

    @if ($errors->has('knowledge_base'))
        <x-clay.alert variant="danger" role="alert">
            <p class="font-display font-bold text-[#1E293B]">Versi belum dapat diterbitkan:</p>
            <ul class="mt-2 list-disc space-y-1 pl-5">
                @foreach ($errors->get('knowledge_base') as $message)
                    <li>{{ $message }}</li>
                @endforeach
            </ul>
        </x-clay.alert>
    @endif

    <form class="glass-card-dense space-y-5 p-6 sm:p-8" method="POST" action="{{ route('admin.knowledge.store') }}">
        @csrf
        <h2 class="text-xl font-extrabold">Buat draft versi</h2>
        <div>
            <label class="clay-label" for="source_version_id">Salin dari versi (opsional)</label>
            <select class="clay-input" id="source_version_id" name="source_version_id">
                <option value="">Draft kosong dengan skala default</option>
                @foreach ($sourceVersions as $sourceVersion)
                    <option value="{{ $sourceVersion->id }}" @selected((string) old('source_version_id') === (string) $sourceVersion->id)>
                        {{ $sourceVersion->version }} · {{ ucfirst($sourceVersion->status) }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="clay-label" for="notes">Catatan perubahan</label>
            <textarea class="clay-input min-h-24" id="notes" name="notes" maxlength="2000">{{ old('notes') }}</textarea>
            <p class="mt-2 text-sm text-[#475569]">Tanpa memilih sumber, skala default sembilan jawaban disiapkan otomatis; Tidak Tahu / Tidak Yakin bernilai 0.</p>
            <p class="mt-1 text-sm text-[#475569]">Jika versi sumber dipilih, aturan beserta status aktif/nonaktif dan skala jawabannya disalin. Perubahan pada draft baru tidak mengubah versi sumber.</p>
        </div>

        <div class="pt-1">
            <button class="clay-btn clay-btn-primary h-12 px-6 text-sm" type="submit">
                <x-clay.icon name="plus" class="size-4" />
                <span>Buat draft</span>
            </button>
        </div>
    </form>

    <form class="glass-card-dense grid gap-3 p-4 sm:grid-cols-[minmax(0,1fr)_14rem_auto_auto] sm:items-end" method="GET" action="{{ route('admin.knowledge.index') }}">
        <div>
            <label class="clay-label mb-1.5 block" for="version-search">Cari versi</label>
            <input class="clay-input w-full" id="version-search" name="q" type="search" value="{{ $search }}" maxlength="120" placeholder="Versi, catatan, atau pembuat">
        </div>
        <div>
            <label class="clay-label mb-1.5 block" for="version-status">Status</label>
            <select class="clay-input w-full" id="version-status" name="status">
                <option value="">Semua status</option>
                <option value="draft" @selected($statusFilter === 'draft')>Draft</option>
                <option value="published" @selected($statusFilter === 'published')>Published</option>
                <option value="retired" @selected($statusFilter === 'retired')>Retired</option>
            </select>
        </div>
        <button class="clay-btn clay-btn-primary min-h-11 px-4 text-sm" type="submit">Terapkan</button>
        <a class="clay-btn clay-btn-secondary min-h-11 px-4 text-sm" href="{{ route('admin.knowledge.index') }}">Reset</a>
    </form>

    <div class="glass-card-dense overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[720px] text-left text-sm">
                <thead class="font-display bg-[#E5EEF5]/80 text-xs font-bold uppercase tracking-wider text-[#475569]">
                    <tr><th class="px-6 py-4">Versi</th><th class="px-6 py-4">Status</th><th class="px-6 py-4">Aturan</th><th class="px-6 py-4">Skala</th><th class="px-6 py-4">Dibuat oleh</th><th class="px-6 py-4">Aksi</th></tr>
                </thead>
                <tbody class="divide-y divide-white/70">
                    @forelse ($versions as $version)
                        @php
                            $badgeVariant = $version->status === 'published' ? 'success' : ($version->status === 'draft' ? 'warning' : 'neutral');
                        @endphp
                        <tr>
                            <td class="px-6 py-4">
                                <p class="font-display font-bold text-[#1E293B]">{{ $version->version }}</p>
                                <p class="mt-1 max-w-xs truncate text-xs text-[#475569]">{{ $version->notes }}</p>
                            </td>
                            <td class="px-6 py-4"><x-clay.badge :variant="$badgeVariant">{{ ucfirst($version->status) }}</x-clay.badge></td>
                            <td class="px-6 py-4 font-medium">{{ $version->knowledge_rules_count }}</td>
                            <td class="px-6 py-4 font-medium">{{ $version->answer_scale_options_count }}/9</td>
                            <td class="px-6 py-4 text-[#475569]">{{ $version->creator?->name ?? '—' }}</td>
                            <td class="px-6 py-4">
                                @if ($version->status === 'draft')
                                    <div class="flex flex-wrap items-center gap-2.5">
                                        <a class="clay-btn clay-btn-secondary h-11 px-4 text-xs" href="{{ route('admin.knowledge.rules.index', $version) }}">
                                            <x-clay.icon name="sliders" class="size-3.5" />
                                            <span>Kelola aturan</span>
                                        </a>
                                        <a class="clay-btn clay-btn-primary h-11 px-4 text-xs" href="{{ route('admin.knowledge.review', $version) }}">
                                            <span>Review & publish</span>
                                            <x-clay.icon name="arrow-right" class="size-3.5" />
                                        </a>
                                    </div>
                                @else
                                    <span class="text-[#475569]">—</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td class="px-6 py-10 text-center text-[#475569]" colspan="6">{{ $search !== '' || $statusFilter !== '' ? 'Tidak ada versi yang cocok dengan pencarian dan filter.' : 'Belum ada versi. Buat draft untuk memulai basis pengetahuan.' }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($versions->hasPages())
            <div class="border-t border-white/70 px-6 py-4">{{ $versions->links() }}</div>
        @endif
    </div>

    <x-clay.alert variant="warning">
        Versi tanpa aturan bersumber dan solusi yang lolos tinjauan keselamatan tidak dapat diterbitkan. Instruksi jumper PSU selalu ditolak.
    </x-clay.alert>
</section>
@endsection
