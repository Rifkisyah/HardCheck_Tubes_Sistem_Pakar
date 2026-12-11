@extends('layouts.app')

@php($moduleLabels = ['components' => 'Komponen hardware', 'damages' => 'Daftar kerusakan', 'symptoms' => 'Daftar gejala'])

@section('title', ($moduleLabels[$module] ?? 'Katalog') . ' · Admin')

@section('content')
<section class="space-y-10">
    <div>
        <a class="clay-btn clay-btn-secondary h-11 px-5 text-sm" href="{{ route('admin.dashboard') }}">
            <x-clay.icon name="arrow-left" class="size-4" />
            <span>Kembali ke Dashboard admin</span>
        </a>
        <h1 class="mt-5 text-3xl font-extrabold tracking-tight sm:text-4xl">{{ $moduleLabels[$module] ?? 'Katalog' }}</h1>
        <p class="mt-2 max-w-3xl leading-relaxed text-[#475569]">@if ($module === 'components') Kelola daftar komponen yang digunakan pada perangkat. @elseif ($module === 'damages') Kelola kerusakan dan hubungkan gejala yang sesuai. @else Kelola gejala yang dapat dihubungkan ke beberapa kerusakan. @endif</p>
    </div>

    <nav class="grid gap-2 rounded-[24px] border border-white/75 bg-white/45 p-2 sm:grid-cols-2 xl:grid-cols-5" aria-label="Modul admin">
        @foreach ([
            ['components', 'Komponen', 'admin.components.index'],
            ['damages', 'Kerusakan', 'admin.damages.index'],
            ['symptoms', 'Gejala', 'admin.symptoms.index'],
            ['rules', 'Aturan gejala', 'admin.forward-rules.index'],
            ['solutions', 'Solusi', 'admin.solutions.index'],
        ] as [$moduleKey, $moduleName, $routeName])
            <a class="{{ $module === $moduleKey ? 'clay-btn clay-btn-primary' : 'clay-btn clay-btn-secondary' }} min-h-11 justify-center px-4 text-sm" href="{{ route($routeName) }}" @if ($module === $moduleKey) aria-current="page" @endif>{{ $moduleName }}</a>
        @endforeach
    </nav>

    @if ($module === 'components')
    <section class="space-y-4" aria-labelledby="components-heading">
        <div>
            <h2 id="components-heading" class="text-2xl font-extrabold">Komponen hardware</h2>
            <p class="mt-1 text-sm text-[#475569]">Contoh: memori, penyimpanan, atau pendingin.</p>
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
                    <div class="flex shrink-0 gap-2">
                        <button class="clay-btn clay-btn-secondary h-11 px-4 text-xs" type="button" data-modal-open="edit-component-{{ $hardwareComponent->id }}">
                            <x-clay.icon name="edit" class="size-3.5" />
                            <span>Edit</span>
                        </button>
                        <form method="POST" action="{{ route('admin.catalog.components.destroy', $hardwareComponent) }}" data-confirm-message="Hapus komponen {{ $hardwareComponent->name }}? Komponen yang masih memiliki data kerusakan tidak dapat dihapus.">
                            @csrf @method('DELETE')
                            <button class="clay-btn clay-btn-secondary h-11 px-4 text-xs text-rose-800" type="submit">Hapus</button>
                        </form>
                    </div>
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
    @endif

    @if ($module === 'damages')
    <section class="space-y-4" aria-labelledby="damages-heading">
        <div>
            <h2 id="damages-heading" class="text-2xl font-extrabold">Daftar kerusakan</h2>
            <p class="mt-1 text-sm text-[#475569]">Klik kerusakan untuk melihat dan mengelola gejala yang terkait.</p>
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
                <label class="clay-label" for="new-dmg-name">Nama kerusakan</label>
                <input class="clay-input" id="new-dmg-name" name="name" required>
            </div>
            <div>
                <label class="clay-label" for="new-dmg-desc">Deskripsi</label>
                <input class="clay-input" id="new-dmg-desc" name="description">
            </div>
            <div class="md:col-span-2">
                <button class="clay-btn clay-btn-primary h-12 px-6 text-sm" type="submit">
                    <x-clay.icon name="plus" class="size-4" />
                    <span>Tambah kerusakan</span>
                </button>
            </div>
        </form>

        <div class="max-h-[36rem] overflow-y-auto overscroll-contain rounded-[24px] border border-white/75 bg-slate-100/35 p-2 sm:p-3" tabindex="0" aria-label="Daftar kerusakan yang dapat digulir">
            <div class="space-y-3">
            @foreach ($damages as $damage)
                <article class="glass-card-dense flex items-start gap-2 rounded-[22px] p-3 sm:p-4">
                    <details class="group min-w-0 flex-1">
                        <summary class="flex min-h-12 cursor-pointer list-none items-center justify-between gap-3 rounded-[16px] p-2 text-left outline-none transition hover:bg-white/50 focus-visible:ring-2 focus-visible:ring-sky-500">
                            <span class="min-w-0">
                                <span class="block truncate font-display font-extrabold text-[#1E293B]">{{ $damage->code }} · {{ $damage->name }}</span>
                                <span class="mt-1 flex flex-wrap items-center gap-2 text-xs font-medium text-[#475569]">
                                    <x-clay.badge :variant="$damage->is_active ? 'success' : 'neutral'">{{ $damage->is_active ? 'Aktif' : 'Nonaktif' }}</x-clay.badge>
                                    <span>{{ $damage->hardwareComponent?->name }} · {{ $damage->symptoms_count }} gejala</span>
                                </span>
                            </span>
                            <span class="shrink-0 text-xl text-[#0284C7] transition-transform group-open:rotate-180" aria-hidden="true">⌄</span>
                        </summary>

                    <div class="mt-3 space-y-3 border-t border-white/70 bg-white/25 p-3 sm:p-5">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <h3 class="font-display font-bold text-[#1E293B]">Gejala untuk {{ $damage->name }}</h3>
                            <div class="flex flex-wrap gap-2">
                                <button class="clay-btn clay-btn-secondary h-10 shrink-0 px-3 text-xs sm:px-4" type="button" data-modal-open="edit-damage-{{ $damage->id }}">
                                    <x-clay.icon name="edit" class="size-3.5" />
                                    <span>Edit kerusakan</span>
                                </button>
                                <form method="POST" action="{{ route('admin.catalog.damages.destroy', $damage) }}" data-confirm-message="Hapus data kerusakan {{ $damage->name }}? Lepaskan gejala dan hapus solusi terkait terlebih dahulu.">
                                    @csrf @method('DELETE')
                                    <button class="clay-btn clay-btn-secondary h-10 px-3 text-xs text-rose-800" type="submit">Hapus</button>
                                </form>
                            </div>
                        </div>
                        <div class="h-[20rem] max-h-[65vh] overflow-y-auto overscroll-contain rounded-[18px] border border-white/80 bg-white/35 p-2.5 sm:p-3" tabindex="0" aria-label="Daftar gejala untuk {{ $damage->name }} yang dapat digulir">
                            <div class="space-y-2.5">
                                @forelse ($damage->symptomRules as $symptomRule)
                                    <div class="grid gap-3 rounded-[16px] border border-white/80 bg-white/75 p-3 sm:p-4 lg:grid-cols-[minmax(0,1fr)_minmax(25rem,30rem)] lg:items-center">
                                        <div class="min-w-0">
                                            <p class="font-medium leading-relaxed text-[#1E293B]">{{ $symptomRule->symptom?->question ?? 'Gejala tidak ditemukan' }}</p>
                                            <div class="mt-2">
                                                <x-clay.badge :variant="$symptomRule->is_active ? 'success' : 'neutral'">{{ $symptomRule->is_active ? 'Digunakan' : 'Nonaktif' }}</x-clay.badge>
                                            </div>
                                        </div>
                                        <div class="grid gap-2 sm:grid-cols-[minmax(0,1fr)_auto] sm:items-end">
                                            <form class="grid grid-cols-[minmax(0,1fr)_auto_auto] items-end gap-2" method="POST" action="{{ route('admin.catalog.damages.symptoms.update', [$damage, $symptomRule]) }}">
                                                @csrf @method('PUT')
                                                <div class="min-w-0">
                                                    <label class="clay-label whitespace-nowrap" for="rule-{{ $symptomRule->id }}-cf">Bobot</label>
                                                    <input class="clay-input h-11" id="rule-{{ $symptomRule->id }}-cf" name="cf_expert" type="number" min="-1" max="1" step="0.01" value="{{ $symptomRule->cf_expert }}" required>
                                                </div>
                                                <input type="hidden" name="is_active" value="0">
                                                <label class="mb-0 inline-flex h-11 items-center gap-2 whitespace-nowrap px-1 text-sm font-medium text-[#475569]">
                                                    <input class="size-4 rounded border-0 text-[#0284C7]" type="checkbox" name="is_active" value="1" @checked($symptomRule->is_active)>
                                                    Aktif
                                                </label>
                                                <button class="clay-btn clay-btn-secondary h-11 min-w-20 px-3 text-xs" type="submit">Simpan</button>
                                            </form>
                                            <form class="flex sm:justify-end" method="POST" action="{{ route('admin.catalog.damages.symptoms.destroy', [$damage, $symptomRule]) }}" data-confirm-message="Lepaskan gejala ini dari kerusakan?">
                                                @csrf @method('DELETE')
                                                <button class="clay-btn clay-btn-secondary h-11 min-w-20 px-3 text-xs" type="submit">Lepas</button>
                                            </form>
                                        </div>
                                    </div>
                                @empty
                                    <p class="rounded-[16px] bg-white/60 p-4 text-sm text-[#475569]">Belum ada gejala yang dihubungkan.</p>
                                @endforelse
                            </div>
                        </div>

                        @php($linkedSymptomIds = $damage->symptomRules->pluck('symptom_id')->all())
                        <form class="grid gap-3 border-t border-white/75 pt-4 sm:grid-cols-[minmax(0,1fr)_12rem_auto] sm:items-end" method="POST" action="{{ route('admin.catalog.damages.symptoms.store', $damage) }}">
                            @csrf
                            <div>
                                <label class="clay-label" for="damage-{{ $damage->id }}-symptom">Tambahkan gejala</label>
                                <select class="clay-input" id="damage-{{ $damage->id }}-symptom" name="symptom_id" required>
                                    <option value="">Pilih gejala</option>
                                    @foreach ($symptoms->whereNotIn('id', $linkedSymptomIds) as $symptomOption)
                                        <option value="{{ $symptomOption->id }}">{{ $symptomOption->code }} · {{ $symptomOption->question }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="clay-label" for="damage-{{ $damage->id }}-weight">Bobot gejala (−1 sampai 1)</label>
                                <input class="clay-input" id="damage-{{ $damage->id }}-weight" name="cf_expert" type="number" min="-1" max="1" step="0.01" required>
                            </div>
                            <button class="clay-btn clay-btn-primary h-12 px-5 text-sm" type="submit">
                                <x-clay.icon name="plus" class="size-4" />
                                <span>Hubungkan</span>
                            </button>
                        </form>
                        <p class="text-xs leading-relaxed text-[#64748B]">Bobot gejala ditetapkan admin sesuai pengetahuan yang digunakan: nilai negatif mengurangi dukungan, 0 netral, nilai positif menambah dukungan.</p>
                    </div>
                    </details>
                </article>
            @endforeach
            </div>
        </div>

        @foreach ($damages as $damage)
            <x-clay.modal id="edit-damage-{{ $damage->id }}" title="Edit kerusakan {{ $damage->code }}" subtitle="Perbarui rincian kerusakan hardware.">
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
                            <span>Kerusakan aktif</span>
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
    </section>
    @endif

    @if ($module === 'symptoms')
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
                            <span class="text-xs font-medium text-[#475569]">{{ $symptom->damage_symptom_rules_count }} kerusakan terkait</span>
                        </div>
                    </div>
                    <div class="flex shrink-0 gap-2">
                        <button class="clay-btn clay-btn-secondary h-11 px-4 text-xs" type="button" data-modal-open="edit-symptom-{{ $symptom->id }}">
                            <x-clay.icon name="edit" class="size-3.5" />
                            <span>Edit</span>
                        </button>
                        <form method="POST" action="{{ route('admin.catalog.symptoms.destroy', $symptom) }}" data-confirm-message="Hapus gejala {{ $symptom->code }}? Lepaskan seluruh hubungan dan hapus aturan gejala terkait terlebih dahulu.">
                            @csrf @method('DELETE')
                            <button class="clay-btn clay-btn-secondary h-11 px-4 text-xs text-rose-800" type="submit">Hapus</button>
                        </form>
                    </div>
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
    @endif
</section>
@endsection
