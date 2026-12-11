@extends('layouts.app')

@section('title', 'Aturan gejala · Admin')

@section('content')
<section class="space-y-8">
    <div>
        <a class="clay-btn clay-btn-secondary h-11 px-5 text-sm" href="{{ route('admin.dashboard') }}">
            <x-clay.icon name="arrow-left" class="size-4" />
            <span>Kembali ke dashboard</span>
        </a>
        <p class="font-display mt-5 text-xs font-bold uppercase tracking-widest text-[#0284C7]">Modul admin</p>
        <h1 class="mt-2 text-3xl font-extrabold tracking-tight sm:text-4xl">Aturan gejala</h1>
        <p class="mt-2 max-w-3xl leading-relaxed text-[#475569]">Tentukan gejala syarat, apakah semua atau salah satunya harus muncul, lalu pilih gejala kesimpulan.</p>
    </div>

    <nav class="grid gap-2 rounded-[24px] border border-white/75 bg-white/45 p-2 sm:grid-cols-2 lg:grid-cols-5" aria-label="Modul admin">
        @foreach ([
            ['Komponen', 'admin.components.index'],
            ['Kerusakan', 'admin.damages.index'],
            ['Gejala', 'admin.symptoms.index'],
            ['Aturan gejala', 'admin.forward-rules.index'],
            ['Solusi', 'admin.solutions.index'],
        ] as [$moduleName, $routeName])
            <a class="{{ $routeName === 'admin.forward-rules.index' ? 'clay-btn clay-btn-primary' : 'clay-btn clay-btn-secondary' }} min-h-11 justify-center px-4 text-sm" href="{{ route($routeName) }}" @if ($routeName === 'admin.forward-rules.index') aria-current="page" @endif>{{ $moduleName }}</a>
        @endforeach
    </nav>

    <x-clay.alert variant="info">
        Pilih “Semua” untuk AND atau “Salah satu” untuk OR. Kekuatan aturan menentukan seberapa kuat fakta hasil kesimpulan. Gejala kesimpulan perlu memiliki relasi kerusakan aktif agar ikut memengaruhi indikasi.
    </x-clay.alert>

    <section class="glass-card space-y-5 p-5 sm:p-7" aria-labelledby="new-rule-heading">
        <div>
            <h2 id="new-rule-heading" class="text-xl font-extrabold">Tambah aturan</h2>
            <p class="mt-1 text-sm leading-relaxed text-[#475569]">Pilih satu atau beberapa gejala syarat dan satu gejala yang akan disimpulkan.</p>
        </div>

        <form class="space-y-5" method="POST" action="{{ route('admin.forward-rules.store') }}">
            @csrf
            <div class="grid gap-5 lg:grid-cols-[minmax(0,1.4fr)_minmax(16rem,1fr)]">
                <fieldset>
                    <legend class="clay-label">Gejala syarat</legend>
                    <label class="clay-label mt-3" for="new-condition-operator">Kapan aturan berlaku?</label>
                    <select class="clay-input mb-3" id="new-condition-operator" name="condition_operator" required>
                        <option value="and" @selected(old('condition_operator', 'and') === 'and')>Semua gejala dipilih</option>
                        <option value="or" @selected(old('condition_operator') === 'or')>Salah satu gejala dipilih</option>
                    </select>
                    <div class="space-y-2" data-symptom-filter>
                        <label class="clay-label" for="new-condition-search">Cari gejala syarat</label>
                        <input class="clay-input mb-2" id="new-condition-search" type="search" placeholder="Ketik nama gejala" data-symptom-filter-input>
                        <div class="h-64 space-y-2 overflow-y-auto overscroll-contain rounded-[20px] border border-white/75 bg-slate-100/45 p-2.5" tabindex="0" aria-label="Pilih gejala syarat" data-symptom-filter-list>
                        @forelse ($activeSymptoms as $symptom)
                            <label class="flex cursor-pointer items-start gap-3 rounded-[15px] bg-white/75 p-3 text-sm leading-relaxed text-[#1E293B] transition hover:bg-white" data-symptom-filter-item data-search-text="{{ $symptom->code }} {{ $symptomPresenter->label($symptom->code, $symptom->question) }}">
                                <input class="mt-1 size-4 shrink-0 rounded border-0 text-[#0284C7]" type="checkbox" name="condition_symptom_ids[]" value="{{ $symptom->id }}" @checked(in_array($symptom->id, old('condition_symptom_ids', []), false))>
                                <span>{{ $symptomPresenter->label($symptom->code, $symptom->question) }}</span>
                            </label>
                        @empty
                            <p class="rounded-[15px] bg-white/75 p-4 text-sm text-[#475569]">Tambahkan gejala aktif terlebih dahulu.</p>
                        @endforelse
                        </div>
                        <p class="hidden text-sm text-[#64748B]" data-symptom-filter-empty>Tidak ada gejala yang cocok dengan pencarian.</p>
                    </div>
                </fieldset>

                <div class="space-y-4">
                    <div class="space-y-2" data-symptom-filter>
                        <label class="clay-label" for="new-conclusion-symptom">Maka simpulkan gejala</label>
                        <input class="clay-input" id="new-conclusion-search" type="search" placeholder="Cari gejala kesimpulan" data-symptom-filter-input>
                        <select class="clay-input" id="new-conclusion-symptom" name="conclusion_symptom_id" required data-symptom-filter-list>
                            <option value="">Pilih gejala kesimpulan</option>
                            @foreach ($activeSymptoms as $symptom)
                                <option value="{{ $symptom->id }}" data-symptom-filter-item data-search-text="{{ $symptom->code }} {{ $symptomPresenter->label($symptom->code, $symptom->question) }}" @selected((string) old('conclusion_symptom_id') === (string) $symptom->id)>{{ $symptomPresenter->label($symptom->code, $symptom->question) }}</option>
                            @endforeach
                        </select>
                        <p class="hidden text-sm text-[#64748B]" data-symptom-filter-empty>Tidak ada gejala yang cocok dengan pencarian.</p>
                    </div>
                    <div>
                        <label class="clay-label" for="new-rule-cf">Kekuatan aturan (0,01–1)</label>
                        <input class="clay-input" id="new-rule-cf" name="cf_expert" type="number" min="0.01" max="1" step="0.01" value="{{ old('cf_expert') }}" required>
                        <p class="mt-2 text-xs leading-relaxed text-[#64748B]">Semakin tinggi nilainya, semakin kuat kesimpulan dari gejala syarat. Nilai ini hanya digunakan sistem.</p>
                    </div>
                    <button class="clay-btn clay-btn-primary h-12 w-full px-5 text-sm sm:w-auto" type="submit">
                        <x-clay.icon name="plus" class="size-4" />
                        <span>Simpan aturan</span>
                    </button>
                </div>
            </div>
        </form>
    </section>

    <section class="space-y-4" aria-labelledby="rules-heading">
        <div>
            <h2 id="rules-heading" class="text-xl font-extrabold">Aturan yang tersedia</h2>
            <p class="mt-1 text-sm text-[#475569]">Urutan aturan digunakan untuk proses pemeriksaan berantai.</p>
        </div>

        <div class="h-[30rem] max-h-[65vh] space-y-3 overflow-y-auto overscroll-contain rounded-[24px] border border-white/75 bg-slate-100/35 p-2 sm:p-3" tabindex="0" aria-label="Daftar aturan Forward Chaining yang dapat digulir">
            @forelse ($rules as $rule)
                @php
                    $isUsable = $rule->conclusionSymptom?->is_active
                        && $rule->conditions->isNotEmpty()
                        && $rule->conditions->every(fn ($condition) => $condition->symptom?->is_active);
                @endphp
                <article class="glass-card-dense rounded-[22px] p-4 sm:p-5">
                    <div class="flex flex-wrap items-start justify-between gap-4">
                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <x-clay.badge :variant="$rule->is_active && $isUsable ? 'success' : 'neutral'">{{ $rule->is_active && $isUsable ? 'Aktif' : 'Tidak digunakan' }}</x-clay.badge>
                                <span class="text-xs font-semibold text-[#64748B]">Kekuatan {{ number_format((float) $rule->cf_expert, 2, ',', '.') }}</span>
                            </div>
                            <p class="mt-3 text-sm leading-relaxed text-[#1E293B]">
                                <span class="font-bold">JIKA</span>
                                {{ $rule->conditions->map(fn ($condition) => $condition->symptom ? $symptomPresenter->label($condition->symptom->code, $condition->symptom->question) : 'Gejala tidak tersedia')->implode($rule->condition_operator === 'or' ? ' ATAU ' : ' DAN ') }}
                            </p>
                            <p class="mt-2 text-sm leading-relaxed text-[#1E293B]">
                                <span class="font-bold">MAKA</span>
                                {{ $rule->conclusionSymptom ? $symptomPresenter->label($rule->conclusionSymptom->code, $rule->conclusionSymptom->question) : 'Gejala tidak tersedia' }}
                            </p>
                            @unless ($isUsable)
                                <p class="mt-2 text-xs text-amber-800">Aktifkan kembali gejala syarat dan kesimpulan agar aturan ini dapat digunakan.</p>
                            @endunless
                        </div>
                        <button class="clay-btn clay-btn-secondary h-11 shrink-0 px-4 text-sm" type="button" data-modal-open="edit-forward-rule-{{ $rule->id }}">
                            <x-clay.icon name="edit" class="size-4" />
                            <span>Edit aturan</span>
                        </button>
                    </div>
                </article>
            @empty
                <div class="glass-card-dense p-6 text-sm leading-relaxed text-[#475569]">
                    Belum ada aturan. Tambahkan aturan yang sudah sesuai dengan pengetahuan perangkat keras yang Anda gunakan; sistem tidak membuat hubungan gejala secara otomatis tanpa aturan.
                </div>
            @endforelse
        </div>

        @foreach ($rules as $rule)
            <x-clay.modal id="edit-forward-rule-{{ $rule->id }}" title="Edit aturan gejala" subtitle="Ubah gejala syarat, kesimpulan, kekuatan, atau status aturan.">
                <form class="space-y-5" method="POST" action="{{ route('admin.forward-rules.update', $rule) }}">
                    @csrf @method('PUT')
                    <fieldset>
                        <legend class="clay-label">Gejala syarat</legend>
                        <label class="clay-label mt-3" for="rule-{{ $rule->id }}-condition-operator">Kapan aturan berlaku?</label>
                        <select class="clay-input mb-3" id="rule-{{ $rule->id }}-condition-operator" name="condition_operator" required>
                            <option value="and" @selected($rule->condition_operator === 'and')>Semua gejala dipilih</option>
                            <option value="or" @selected($rule->condition_operator === 'or')>Salah satu gejala dipilih</option>
                        </select>
                        <div class="space-y-2" data-symptom-filter>
                            <label class="clay-label" for="rule-{{ $rule->id }}-condition-search">Cari gejala syarat</label>
                            <input class="clay-input mb-2" id="rule-{{ $rule->id }}-condition-search" type="search" placeholder="Ketik nama gejala" data-symptom-filter-input>
                            <div class="h-56 space-y-2 overflow-y-auto overscroll-contain rounded-[20px] border border-white/75 bg-slate-100/45 p-2.5" tabindex="0" aria-label="Ubah gejala syarat" data-symptom-filter-list>
                            @foreach ($activeSymptoms as $symptom)
                                <label class="flex cursor-pointer items-start gap-3 rounded-[15px] bg-white/75 p-3 text-sm leading-relaxed text-[#1E293B] transition hover:bg-white" data-symptom-filter-item data-search-text="{{ $symptom->code }} {{ $symptomPresenter->label($symptom->code, $symptom->question) }}">
                                    <input class="mt-1 size-4 shrink-0 rounded border-0 text-[#0284C7]" type="checkbox" name="condition_symptom_ids[]" value="{{ $symptom->id }}" @checked($rule->conditions->contains(fn ($condition) => (int) $condition->symptom_id === (int) $symptom->id))>
                                    <span>{{ $symptomPresenter->label($symptom->code, $symptom->question) }}</span>
                                </label>
                            @endforeach
                            </div>
                            <p class="hidden text-sm text-[#64748B]" data-symptom-filter-empty>Tidak ada gejala yang cocok dengan pencarian.</p>
                        </div>
                    </fieldset>
                    <div class="space-y-2" data-symptom-filter>
                        <label class="clay-label" for="rule-{{ $rule->id }}-conclusion">Maka simpulkan gejala</label>
                        <input class="clay-input" id="rule-{{ $rule->id }}-conclusion-search" type="search" placeholder="Cari gejala kesimpulan" data-symptom-filter-input>
                        <select class="clay-input" id="rule-{{ $rule->id }}-conclusion" name="conclusion_symptom_id" required data-symptom-filter-list>
                            @foreach ($activeSymptoms as $symptom)
                                <option value="{{ $symptom->id }}" data-symptom-filter-item data-search-text="{{ $symptom->code }} {{ $symptomPresenter->label($symptom->code, $symptom->question) }}" @selected((int) $rule->conclusion_symptom_id === (int) $symptom->id)>{{ $symptomPresenter->label($symptom->code, $symptom->question) }}</option>
                            @endforeach
                        </select>
                        <p class="hidden text-sm text-[#64748B]" data-symptom-filter-empty>Tidak ada gejala yang cocok dengan pencarian.</p>
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="clay-label" for="rule-{{ $rule->id }}-cf">Kekuatan aturan (0,01–1)</label>
                            <input class="clay-input" id="rule-{{ $rule->id }}-cf" name="cf_expert" type="number" min="0.01" max="1" step="0.01" value="{{ $rule->cf_expert }}" required>
                        </div>
                        <label class="clay-check-pill self-end">
                            <input type="hidden" name="is_active" value="0">
                            <input class="size-4 rounded border-0 text-[#0284C7]" type="checkbox" name="is_active" value="1" @checked($rule->is_active)>
                            <span>Aturan aktif</span>
                        </label>
                    </div>
                    <div class="flex flex-wrap justify-end gap-3 border-t border-white/70 pt-5">
                        <button class="clay-btn clay-btn-secondary h-11 px-5 text-sm" type="button" data-modal-close>Batal</button>
                        <button class="clay-btn clay-btn-primary h-11 px-6 text-sm" type="submit">
                            <x-clay.icon name="check" class="size-4" />
                            <span>Simpan</span>
                        </button>
                    </div>
                </form>
                <form class="mt-3 flex justify-end border-t border-white/70 pt-3" method="POST" action="{{ route('admin.forward-rules.destroy', $rule) }}" data-confirm-message="Hapus aturan gejala ini?">
                    @csrf @method('DELETE')
                    <button class="clay-btn clay-btn-secondary h-11 px-4 text-sm" type="submit">Hapus aturan</button>
                </form>
            </x-clay.modal>
        @endforeach
    </section>
</section>
@endsection
