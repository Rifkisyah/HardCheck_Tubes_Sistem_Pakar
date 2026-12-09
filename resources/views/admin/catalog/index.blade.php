@extends('layouts.app')

@section('title', 'Katalog pengetahuan · Admin')

@section('content')
<section class="space-y-10">
    <div>
        <a class="clay-btn clay-btn-secondary h-11 px-5 text-sm" href="{{ route('admin.dashboard') }}">
            <x-clay.icon name="arrow-left" class="size-4" />
            <span>Kembali ke Dashboard admin</span>
        </a>
        <h1 class="mt-5 text-3xl font-extrabold tracking-tight sm:text-4xl">Katalog pengetahuan</h1>
        <p class="mt-2 max-w-3xl leading-relaxed text-[#475569]">Master yang sudah dipakai versi published/retired dikunci agar konsultasi dan histori tetap konsisten. Untuk perubahan tersebut, buat kode baru dan draft knowledge base baru.</p>
    </div>

    <section class="space-y-4" aria-labelledby="components-heading">
        <div>
            <h2 id="components-heading" class="text-2xl font-extrabold">Komponen hardware</h2>
            <p class="mt-1 text-sm text-[#475569]">Kategori sumber yang dipakai hipotesis kerusakan.</p>
        </div>
        <form class="glass-card-dense grid gap-4 p-5 sm:p-6 md:grid-cols-[150px_1fr_1.5fr_auto]" method="POST" action="{{ route('admin.catalog.components.store') }}">
            @csrf
            <div>
                <label class="clay-label" for="new-comp-code">Kode</label>
                <input class="clay-input" id="new-comp-code" name="code" value="{{ old('code') }}" required>
            </div>
            <div>
                <label class="clay-label" for="new-comp-name">Nama</label>
                <input class="clay-input" id="new-comp-name" name="name" value="{{ old('name') }}" required>
            </div>
            <div>
                <label class="clay-label" for="new-comp-desc">Deskripsi</label>
                <input class="clay-input" id="new-comp-desc" name="description" value="{{ old('description') }}">
            </div>
            <button class="clay-btn clay-btn-primary h-12 self-end px-6 text-sm" type="submit">
                <x-clay.icon name="plus" class="size-4" />
                <span>Tambah</span>
            </button>
        </form>

        <div class="grid gap-4 md:grid-cols-2">
            @foreach ($components as $hardwareComponent)
                <article class="glass-card-dense flex items-center justify-between gap-4 p-5">
                    <div class="min-w-0">
                        <p class="font-display font-extrabold text-[#1E293B]">{{ $hardwareComponent->code }} · {{ $hardwareComponent->name }}</p>
                        <div class="mt-2 flex flex-wrap items-center gap-2">
                            <x-clay.badge :variant="$hardwareComponent->is_active ? 'success' : 'neutral'">{{ $hardwareComponent->is_active ? 'Aktif' : 'Nonaktif' }}</x-clay.badge>
                            <span class="text-xs font-medium text-[#475569]">{{ $hardwareComponent->damage_hypotheses_count }} hipotesis</span>
                        </div>
                    </div>
                    <button class="clay-btn clay-btn-secondary h-11 shrink-0 px-4 text-xs" type="button" data-modal-open="edit-component-{{ $hardwareComponent->id }}">
                        <x-clay.icon name="edit" class="size-3.5" />
                        <span>Edit</span>
                    </button>
                </article>

                <x-clay.modal id="edit-component-{{ $hardwareComponent->id }}" title="Edit komponen {{ $hardwareComponent->code }}" subtitle="Perbarui kode, nama, deskripsi, atau status aktif komponen.">
                    <form class="grid gap-5 sm:grid-cols-2" method="POST" action="{{ route('admin.catalog.components.update', $hardwareComponent) }}">
                        @csrf @method('PUT')
                        <div>
                            <label class="clay-label" for="comp-{{ $hardwareComponent->id }}-code">Kode</label>
                            <input class="clay-input" id="comp-{{ $hardwareComponent->id }}-code" name="code" value="{{ $hardwareComponent->code }}" required>
                        </div>
                        <div>
                            <label class="clay-label" for="comp-{{ $hardwareComponent->id }}-name">Nama</label>
                            <input class="clay-input" id="comp-{{ $hardwareComponent->id }}-name" name="name" value="{{ $hardwareComponent->name }}" required>
                        </div>
                        <div class="sm:col-span-2">
                            <label class="clay-label" for="comp-{{ $hardwareComponent->id }}-desc">Deskripsi</label>
                            <textarea class="clay-input min-h-24" id="comp-{{ $hardwareComponent->id }}-desc" name="description">{{ $hardwareComponent->description }}</textarea>
                        </div>
                        <div class="sm:col-span-2">
                            <label class="clay-check-pill">
                                <input type="hidden" name="is_active" value="0">
                                <input class="size-4 rounded border-0 bg-[#E5EEF5] text-[#0284C7] shadow-clayPressed" type="checkbox" name="is_active" value="1" @checked($hardwareComponent->is_active)>
                                <span>Komponen aktif</span>
                            </label>
                        </div>
                        <div class="flex flex-wrap justify-end gap-3 border-t border-white/70 pt-5 sm:col-span-2">
                            <button class="clay-btn clay-btn-secondary h-11 px-5 text-sm" type="button" data-modal-close>Batal</button>
                            <button class="clay-btn clay-btn-primary h-11 px-6 text-sm" type="submit">
                                <x-clay.icon name="check" class="size-4" />
                                <span>Simpan</span>
                            </button>
                        </div>
                    </form>
                </x-clay.modal>
            @endforeach
        </div>
    </section>

    <section class="space-y-4" aria-labelledby="damages-heading">
        <div>
            <h2 id="damages-heading" class="text-2xl font-extrabold">Hipotesis kerusakan</h2>
            <p class="mt-1 text-sm text-[#475569]">Cakupan pembuatan baru dibatasi pada hardware; bobot hanya diatur melalui aturan bersumber.</p>
        </div>
        <form class="glass-card-dense grid gap-4 p-5 sm:p-6 md:grid-cols-2" method="POST" action="{{ route('admin.catalog.damages.store') }}">
            @csrf
            <div>
                <label class="clay-label" for="new-dmg-code">Kode</label>
                <input class="clay-input" id="new-dmg-code" name="code" required>
            </div>
            <div>
                <label class="clay-label" for="new-dmg-comp">Komponen</label>
                <select class="clay-input" id="new-dmg-comp" name="hardware_component_id" required>
                    <option value="">Pilih komponen</option>
                    @foreach ($components->where('is_active', true) as $hardwareComponent)<option value="{{ $hardwareComponent->id }}">{{ $hardwareComponent->code }} · {{ $hardwareComponent->name }}</option>@endforeach
                </select>
            </div>
            <div>
                <label class="clay-label" for="new-dmg-name">Nama hipotesis</label>
                <input class="clay-input" id="new-dmg-name" name="name" required>
            </div>
            <div>
                <label class="clay-label" for="new-dmg-desc">Deskripsi</label>
                <input class="clay-input" id="new-dmg-desc" name="description">
            </div>
            <div class="md:col-span-2">
                <button class="clay-btn clay-btn-primary h-12 px-6 text-sm" type="submit">
                    <x-clay.icon name="plus" class="size-4" />
                    <span>Tambah hipotesis</span>
                </button>
            </div>
        </form>

        <div class="space-y-3">
            @foreach ($damages as $damage)
                <article class="glass-card-dense flex flex-wrap items-center justify-between gap-4 p-5">
                    <div class="min-w-0">
                        <p class="font-display font-extrabold text-[#1E293B]">{{ $damage->code }} · {{ $damage->name }}</p>
                        <div class="mt-2 flex flex-wrap items-center gap-2.5">
                            <x-clay.badge :variant="$damage->is_active ? 'success' : 'neutral'">{{ $damage->is_active ? 'Aktif' : 'Nonaktif' }}</x-clay.badge>
                            <span class="text-xs font-medium text-[#475569]">{{ $damage->hardwareComponent?->name }} · {{ $damage->knowledge_rules_count }} aturan</span>
                        </div>
                    </div>
                    <button class="clay-btn clay-btn-secondary h-11 shrink-0 px-4 text-xs" type="button" data-modal-open="edit-damage-{{ $damage->id }}">
                        <x-clay.icon name="edit" class="size-3.5" />
                        <span>Edit</span>
                    </button>
                </article>

                <x-clay.modal id="edit-damage-{{ $damage->id }}" title="Edit hipotesis {{ $damage->code }}" subtitle="Perbarui rincian hipotesis kerusakan hardware.">
                    <form class="grid gap-5 sm:grid-cols-2" method="POST" action="{{ route('admin.catalog.damages.update', $damage) }}">
                        @csrf @method('PUT')
                        <div>
                            <label class="clay-label" for="dmg-{{ $damage->id }}-code">Kode</label>
                            <input class="clay-input" id="dmg-{{ $damage->id }}-code" name="code" value="{{ $damage->code }}" required>
                        </div>
                        <div>
                            <label class="clay-label" for="dmg-{{ $damage->id }}-comp">Komponen</label>
                            <select class="clay-input" id="dmg-{{ $damage->id }}-comp" name="hardware_component_id" required>
                                @foreach ($components->where('is_active', true) as $hardwareComponent)
                                    <option value="{{ $hardwareComponent->id }}" @selected($damage->hardware_component_id === $hardwareComponent->id)>{{ $hardwareComponent->code }} · {{ $hardwareComponent->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="sm:col-span-2">
                            <label class="clay-label" for="dmg-{{ $damage->id }}-name">Nama</label>
                            <input class="clay-input" id="dmg-{{ $damage->id }}-name" name="name" value="{{ $damage->name }}" required>
                        </div>
                        <div class="sm:col-span-2">
                            <label class="clay-label" for="dmg-{{ $damage->id }}-desc">Deskripsi</label>
                            <textarea class="clay-input min-h-24" id="dmg-{{ $damage->id }}-desc" name="description">{{ $damage->description }}</textarea>
                        </div>
                        <div class="sm:col-span-2">
                            <label class="clay-check-pill">
                                <input type="hidden" name="is_active" value="0">
                                <input class="size-4 rounded border-0 bg-[#E5EEF5] text-[#0284C7] shadow-clayPressed" type="checkbox" name="is_active" value="1" @checked($damage->is_active)>
                                <span>Hipotesis aktif</span>
                            </label>
                        </div>
                        <div class="flex flex-wrap justify-end gap-3 border-t border-white/70 pt-5 sm:col-span-2">
                            <button class="clay-btn clay-btn-secondary h-11 px-5 text-sm" type="button" data-modal-close>Batal</button>
                            <button class="clay-btn clay-btn-primary h-11 px-6 text-sm" type="submit">
                                <x-clay.icon name="check" class="size-4" />
                                <span>Simpan</span>
                            </button>
                        </div>
                    </form>
                </x-clay.modal>
            @endforeach
        </div>
    </section>

    <section class="space-y-4" aria-labelledby="symptoms-heading">
        <div>
            <h2 id="symptoms-heading" class="text-2xl font-extrabold">Gejala</h2>
            <p class="mt-1 text-sm text-[#475569]">Gunakan kondisi yang dapat diamati, bukan nama diagnosis.</p>
        </div>
        <form class="glass-card-dense grid gap-4 p-5 sm:p-6 md:grid-cols-[150px_1.5fr_1.5fr_auto]" method="POST" action="{{ route('admin.catalog.symptoms.store') }}">
            @csrf
            <div>
                <label class="clay-label" for="new-sym-code">Kode</label>
                <input class="clay-input" id="new-sym-code" name="code" required>
            </div>
            <div>
                <label class="clay-label" for="new-sym-question">Pertanyaan/gejala</label>
                <input class="clay-input" id="new-sym-question" name="question" required>
            </div>
            <div>
                <label class="clay-label" for="new-sym-expl">Penjelasan</label>
                <input class="clay-input" id="new-sym-expl" name="explanation">
            </div>
            <button class="clay-btn clay-btn-primary h-12 self-end px-6 text-sm" type="submit">
                <x-clay.icon name="plus" class="size-4" />
                <span>Tambah</span>
            </button>
        </form>

        <div class="space-y-3">
            @foreach ($symptoms as $symptom)
                <article class="glass-card-dense flex flex-wrap items-center justify-between gap-4 p-5">
                    <div class="min-w-0 flex-1">
                        <p class="font-display font-extrabold text-[#1E293B]">{{ $symptom->code }} · {{ $symptom->question }}</p>
                        <div class="mt-2 flex flex-wrap items-center gap-2.5">
                            <x-clay.badge :variant="$symptom->is_active ? 'success' : 'neutral'">{{ $symptom->is_active ? 'Aktif' : 'Nonaktif' }}</x-clay.badge>
                            <span class="text-xs font-medium text-[#475569]">{{ $symptom->knowledge_rules_count }} aturan</span>
                        </div>
                    </div>
                    <button class="clay-btn clay-btn-secondary h-11 shrink-0 px-4 text-xs" type="button" data-modal-open="edit-symptom-{{ $symptom->id }}">
                        <x-clay.icon name="edit" class="size-3.5" />
                        <span>Edit</span>
                    </button>
                </article>

                <x-clay.modal id="edit-symptom-{{ $symptom->id }}" title="Edit gejala {{ $symptom->code }}" subtitle="Gunakan bahasa gejala yang mudah diamati pengguna.">
                    <form class="grid gap-5 sm:grid-cols-2" method="POST" action="{{ route('admin.catalog.symptoms.update', $symptom) }}">
                        @csrf @method('PUT')
                        <div>
                            <label class="clay-label" for="sym-{{ $symptom->id }}-code">Kode</label>
                            <input class="clay-input" id="sym-{{ $symptom->id }}-code" name="code" value="{{ $symptom->code }}" required>
                        </div>
                        <div class="sm:col-span-2">
                            <label class="clay-label" for="sym-{{ $symptom->id }}-question">Gejala / pertanyaan</label>
                            <input class="clay-input" id="sym-{{ $symptom->id }}-question" name="question" value="{{ $symptom->question }}" required>
                        </div>
                        <div class="sm:col-span-2">
                            <label class="clay-label" for="sym-{{ $symptom->id }}-expl">Penjelasan</label>
                            <textarea class="clay-input min-h-24" id="sym-{{ $symptom->id }}-expl" name="explanation">{{ $symptom->explanation }}</textarea>
                        </div>
                        <div class="sm:col-span-2">
                            <label class="clay-check-pill">
                                <input type="hidden" name="is_active" value="0">
                                <input class="size-4 rounded border-0 bg-[#E5EEF5] text-[#0284C7] shadow-clayPressed" type="checkbox" name="is_active" value="1" @checked($symptom->is_active)>
                                <span>Gejala aktif</span>
                            </label>
                        </div>
                        <div class="flex flex-wrap justify-end gap-3 border-t border-white/70 pt-5 sm:col-span-2">
                            <button class="clay-btn clay-btn-secondary h-11 px-5 text-sm" type="button" data-modal-close>Batal</button>
                            <button class="clay-btn clay-btn-primary h-11 px-6 text-sm" type="submit">
                                <x-clay.icon name="check" class="size-4" />
                                <span>Simpan</span>
                            </button>
                        </div>
                    </form>
                </x-clay.modal>
            @endforeach
        </div>
    </section>
</section>
@endsection
