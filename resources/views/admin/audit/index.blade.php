@extends('layouts.app')

@section('title', 'Audit perubahan · Admin')

@section('content')
<section class="space-y-7">
    <div>
        <a class="clay-btn clay-btn-secondary h-11 px-5 text-sm" href="{{ route('admin.dashboard') }}">
            <x-clay.icon name="arrow-left" class="size-4" />
            <span>Kembali ke Dashboard admin</span>
        </a>
        <h1 class="mt-5 text-3xl font-extrabold tracking-tight sm:text-4xl">Audit perubahan</h1>
        <p class="mt-2 text-sm leading-relaxed text-[#475569]">Log mencatat perubahan basis pengetahuan, sumber, katalog, dan role akun. Jangan memasukkan sandi, token, atau data pribadi ke alasan perubahan.</p>
    </div>

    <form class="glass-card-dense grid gap-3 p-4 sm:grid-cols-[minmax(0,1fr)_minmax(12rem,0.7fr)_minmax(12rem,0.7fr)_auto_auto] sm:items-end" method="GET" action="{{ route('admin.audit.index') }}">
        <div>
            <label class="clay-label mb-1.5 block" for="audit-search">Cari audit</label>
            <input class="clay-input w-full" id="audit-search" name="q" type="search" value="{{ $search }}" maxlength="120" placeholder="Aksi, admin, alasan, atau ID record">
        </div>
        <div>
            <label class="clay-label mb-1.5 block" for="audit-action">Aksi</label>
            <select class="clay-input w-full" id="audit-action" name="action">
                <option value="">Semua aksi</option>
                @foreach ($actions as $action)
                    <option value="{{ $action }}" @selected($actionFilter === $action)>{{ $action }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="clay-label mb-1.5 block" for="audit-entity">Jenis data</label>
            <select class="clay-input w-full" id="audit-entity" name="entity_type">
                <option value="">Semua jenis</option>
                @foreach ($entityTypes as $entityType)
                    <option value="{{ $entityType }}" @selected($entityTypeFilter === $entityType)>{{ str($entityType)->replace('_', ' ')->title() }}</option>
                @endforeach
            </select>
        </div>
        <button class="clay-btn clay-btn-primary min-h-11 px-4 text-sm" type="submit">Terapkan</button>
        <a class="clay-btn clay-btn-secondary min-h-11 px-4 text-sm" href="{{ route('admin.audit.index') }}">Reset</a>
    </form>

    <div class="space-y-4">
        @forelse ($logs as $log)
            <details class="glass-card-dense p-6">
                <summary class="flex cursor-pointer list-none flex-wrap items-center justify-between gap-3">
                    <div class="flex flex-wrap items-center gap-2.5">
                        <span class="font-display font-extrabold text-[#1E293B]">{{ $log->action }}</span>
                        <x-clay.badge variant="accent">{{ $log->entity_type }} #{{ $log->entity_id }}</x-clay.badge>
                        <span class="text-xs font-medium text-[#475569]">{{ $log->created_at->format('d M Y, H:i:s') }} · {{ $log->actor?->name ?? 'Sistem' }}</span>
                    </div>
                    <x-clay.icon name="chevron-down" class="size-4 text-[#475569]" />
                </summary>
                <p class="mt-4 text-sm leading-relaxed text-[#475569]">{{ $log->reason ?: 'Tidak ada alasan yang dicatat.' }}</p>
                @if ($log->before_json)
                    <div class="mt-4">
                        <h2 class="clay-label">Sebelum</h2>
                        <pre class="clay-recessed-panel mt-1 overflow-x-auto p-4 text-xs text-[#1E293B]">{{ json_encode($log->before_json, JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE) }}</pre>
                    </div>
                @endif
                @if ($log->after_json)
                    <div class="mt-4">
                        <h2 class="clay-label">Sesudah</h2>
                        <pre class="clay-recessed-panel mt-1 overflow-x-auto p-4 text-xs text-[#1E293B]">{{ json_encode($log->after_json, JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE) }}</pre>
                    </div>
                @endif
            </details>
        @empty
            <x-clay.card variant="dense" padding="p-8 text-center">
                <p class="text-sm text-[#475569]">{{ $search !== '' || $actionFilter !== '' || $entityTypeFilter !== '' ? 'Tidak ada catatan audit yang cocok dengan filter.' : 'Belum ada catatan audit.' }}</p>
            </x-clay.card>
        @endforelse
    </div>

    @if ($logs->hasPages())
        <x-clay.card variant="dense" padding="px-5 py-4">{{ $logs->links() }}</x-clay.card>
    @endif
</section>
@endsection
