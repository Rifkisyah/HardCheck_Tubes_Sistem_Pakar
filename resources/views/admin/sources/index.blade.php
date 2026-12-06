@extends('layouts.app')

@section('title', 'Sumber pengetahuan · Admin')

@section('content')
<section class="space-y-7">
    <div>
        <a class="clay-btn clay-btn-secondary h-11 px-5 text-sm" href="{{ route('admin.dashboard') }}">
            <x-clay.icon name="arrow-left" class="size-4" />
            <span>Kembali ke Dashboard admin</span>
        </a>
        <h1 class="mt-5 text-3xl font-extrabold tracking-tight sm:text-4xl">Sumber pengetahuan</h1>
        <p class="mt-2 max-w-3xl leading-relaxed text-[#475569]">Setiap aturan CF harus menunjuk sumber dan lokasi klaim. Jangan menyimpan bobot tanpa provenance.</p>
    </div>

    <form class="glass-card-dense grid gap-5 p-6 sm:p-8 md:grid-cols-2" method="POST" action="{{ route('admin.sources.store') }}">
        @csrf
        <h2 class="text-xl font-extrabold md:col-span-2">Tambah sumber</h2>
        <div class="md:col-span-2">
            <label class="clay-label" for="title">Judul</label>
            <input class="clay-input" id="title" name="title" value="{{ old('title') }}" required>
            @error('title')<p class="mt-1.5 text-sm font-medium text-rose-700">{{ $message }}</p>@enderror
        </div>
        <div><label class="clay-label" for="authors">Penulis</label><input class="clay-input" id="authors" name="authors" value="{{ old('authors') }}"></div>
        <div><label class="clay-label" for="publication">Publikasi</label><input class="clay-input" id="publication" name="publication" value="{{ old('publication') }}"></div>
        <div><label class="clay-label" for="publication_year">Tahun</label><input class="clay-input" id="publication_year" name="publication_year" type="number" min="1900" max="2100" value="{{ old('publication_year') }}"></div>
        <div><label class="clay-label" for="identifier">Identifier / edisi</label><input class="clay-input" id="identifier" name="identifier" value="{{ old('identifier') }}"></div>
        <div><label class="clay-label" for="source_table">Tabel/bagian sumber</label><input class="clay-input" id="source_table" name="source_table" value="{{ old('source_table') }}"></div>
        <div><label class="clay-label" for="source_pages">Halaman</label><input class="clay-input" id="source_pages" name="source_pages" value="{{ old('source_pages') }}"></div>
        <div class="md:col-span-2"><label class="clay-label" for="url">URL (opsional)</label><input class="clay-input" id="url" name="url" type="url" value="{{ old('url') }}"></div>
        <div class="md:col-span-2"><label class="clay-label" for="notes">Catatan</label><textarea class="clay-input min-h-24" id="notes" name="notes">{{ old('notes') }}</textarea></div>
        <div class="md:col-span-2">
            <button class="clay-btn clay-btn-primary h-12 px-6 text-sm" type="submit">
                <x-clay.icon name="plus" class="size-4" />
                <span>Simpan sumber</span>
            </button>
        </div>
    </form>

    <div class="space-y-4">
        @forelse ($sources as $source)
            <article class="glass-card-dense flex flex-wrap items-center justify-between gap-4 p-6">
                <div class="min-w-0 flex-1">
                    <p class="font-display text-lg font-extrabold text-[#1E293B]">{{ $source->title }}</p>
                    <div class="mt-2 flex flex-wrap items-center gap-2.5">
                        @if ($source->publication_year)
                            <x-clay.badge variant="info">{{ $source->publication_year }}</x-clay.badge>
                        @endif
                        <x-clay.badge variant="neutral">{{ $source->knowledge_rules_count }} aturan</x-clay.badge>
                        @if ($source->authors)
                            <span class="text-xs font-medium text-[#475569]">{{ $source->authors }}</span>
                        @endif
                    </div>
                </div>
                <button class="clay-btn clay-btn-secondary h-11 shrink-0 px-5 text-xs" type="button" data-modal-open="edit-source-{{ $source->id }}">
                    <x-clay.icon name="edit" class="size-3.5" />
                    <span>Edit metadata</span>
                </button>
            </article>

            <x-clay.modal id="edit-source-{{ $source->id }}" title="Edit metadata sumber" subtitle="{{ $source->title }}">
                <form class="grid gap-4 md:grid-cols-2" method="POST" action="{{ route('admin.sources.update', $source) }}">
                    @csrf @method('PUT')
                    <div class="md:col-span-2"><label class="clay-label" for="src-{{ $source->id }}-title">Judul</label><input class="clay-input" id="src-{{ $source->id }}-title" name="title" value="{{ $source->title }}" required></div>
                    <div><label class="clay-label" for="src-{{ $source->id }}-authors">Penulis</label><input class="clay-input" id="src-{{ $source->id }}-authors" name="authors" value="{{ $source->authors }}"></div>
                    <div><label class="clay-label" for="src-{{ $source->id }}-pub">Publikasi</label><input class="clay-input" id="src-{{ $source->id }}-pub" name="publication" value="{{ $source->publication }}"></div>
                    <div><label class="clay-label" for="src-{{ $source->id }}-year">Tahun</label><input class="clay-input" id="src-{{ $source->id }}-year" type="number" min="1900" max="2100" name="publication_year" value="{{ $source->publication_year }}"></div>
                    <div><label class="clay-label" for="src-{{ $source->id }}-id">Identifier</label><input class="clay-input" id="src-{{ $source->id }}-id" name="identifier" value="{{ $source->identifier }}"></div>
                    <div><label class="clay-label" for="src-{{ $source->id }}-table">Tabel/bagian</label><input class="clay-input" id="src-{{ $source->id }}-table" name="source_table" value="{{ $source->source_table }}"></div>
                    <div><label class="clay-label" for="src-{{ $source->id }}-pages">Halaman</label><input class="clay-input" id="src-{{ $source->id }}-pages" name="source_pages" value="{{ $source->source_pages }}"></div>
                    <div class="md:col-span-2"><label class="clay-label" for="src-{{ $source->id }}-url">URL</label><input class="clay-input" id="src-{{ $source->id }}-url" type="url" name="url" value="{{ $source->url }}"></div>
                    <div class="md:col-span-2"><label class="clay-label" for="src-{{ $source->id }}-notes">Catatan</label><textarea class="clay-input min-h-24" id="src-{{ $source->id }}-notes" name="notes">{{ $source->notes }}</textarea></div>
                    <div class="flex flex-wrap justify-end gap-3 border-t border-white/70 pt-5 md:col-span-2">
                        <button class="clay-btn clay-btn-secondary h-11 px-5 text-sm" type="button" data-modal-close>Batal</button>
                        <button class="clay-btn clay-btn-primary h-11 px-6 text-sm" type="submit">
                            <x-clay.icon name="check" class="size-4" />
                            <span>Perbarui metadata</span>
                        </button>
                    </div>
                </form>
            </x-clay.modal>
        @empty
            <x-clay.card variant="dense" padding="p-6">
                <p class="text-sm text-[#475569]">Belum ada sumber terdaftar.</p>
            </x-clay.card>
        @endforelse
        @if ($sources->hasPages())
            <x-clay.card variant="dense" padding="px-5 py-4">{{ $sources->links() }}</x-clay.card>
        @endif
    </div>
</section>
@endsection
