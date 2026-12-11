@extends('layouts.app')

@section('title', 'Solusi · Admin')

@section('content')
<section class="space-y-8">
    <div>
        <a class="clay-btn clay-btn-secondary h-11 px-5 text-sm" href="{{ route('admin.dashboard') }}">
            <x-clay.icon name="arrow-left" class="size-4" />
            <span>Kembali ke dashboard</span>
        </a>
        <p class="font-display mt-5 text-xs font-bold uppercase tracking-widest text-[#0284C7]">Modul admin</p>
        <h1 class="mt-2 text-3xl font-extrabold tracking-tight sm:text-4xl">Solusi kerusakan</h1>
        <p class="mt-2 max-w-3xl leading-relaxed text-[#475569]">Tulis panduan yang bisa membantu user menangani kerusakan dengan aman. Panduan baru menunggu tinjauan dan tidak langsung tampil pada hasil konsultasi.</p>
    </div>

    <nav class="grid gap-2 rounded-[24px] border border-white/75 bg-white/45 p-2 sm:grid-cols-2 xl:grid-cols-5" aria-label="Modul admin">
        @foreach ([
            ['Komponen', 'admin.components.index'],
            ['Kerusakan', 'admin.damages.index'],
            ['Gejala', 'admin.symptoms.index'],
            ['Aturan gejala', 'admin.forward-rules.index'],
            ['Solusi', 'admin.solutions.index'],
        ] as [$moduleName, $routeName])
            <a class="{{ $routeName === 'admin.solutions.index' ? 'clay-btn clay-btn-primary' : 'clay-btn clay-btn-secondary' }} min-h-11 justify-center px-4 text-sm" href="{{ route($routeName) }}" @if ($routeName === 'admin.solutions.index') aria-current="page" @endif>{{ $moduleName }}</a>
        @endforeach
    </nav>

    <x-clay.alert variant="warning">
        Solusi hanya tampil kepada user jika ditinjau teknisi, statusnya disetujui, tingkat keamanannya dinyatakan aman, dan solusi diaktifkan. Jangan masukkan langkah membuka catu daya, melakukan jumper, atau menyentuh rangkaian bertegangan.
    </x-clay.alert>

    <section class="glass-card space-y-5 p-5 sm:p-7" aria-labelledby="new-solution-heading">
        <div>
            <h2 id="new-solution-heading" class="text-xl font-extrabold">Tambah solusi</h2>
            <p class="mt-1 text-sm leading-relaxed text-[#475569]">Solusi baru dimulai dengan status menunggu tinjauan dan tidak aktif.</p>
        </div>

        <form class="grid gap-4 md:grid-cols-2" method="POST" action="{{ route('admin.solutions.store') }}">
            @csrf
            <div>
                <label class="clay-label" for="new-solution-damage">Untuk kerusakan</label>
                <select class="clay-input" id="new-solution-damage" name="damage_hypothesis_id" required>
                    <option value="">Pilih kerusakan</option>
                    @foreach ($damages as $damage)
                        <option value="{{ $damage->id }}" @selected((string) old('damage_hypothesis_id') === (string) $damage->id)>{{ $damage->code }} · {{ $damage->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="clay-label" for="new-solution-title">Judul panduan</label>
                <input class="clay-input" id="new-solution-title" name="title" maxlength="160" value="{{ old('title') }}" required>
            </div>
            <div class="md:col-span-2">
                <label class="clay-label" for="new-solution-instructions">Isi panduan</label>
                <textarea class="clay-input min-h-32" id="new-solution-instructions" name="instructions" maxlength="10000" required>{{ old('instructions') }}</textarea>
            </div>
            <div class="md:col-span-2">
                <label class="clay-label" for="new-solution-review-notes">Catatan tinjauan dari dataset</label>
                <textarea class="clay-input min-h-24" id="new-solution-review-notes" name="review_notes" maxlength="3000">{{ old('review_notes') }}</textarea>
            </div>
            <div>
                <label class="clay-label" for="new-solution-safety">Keamanan panduan</label>
                <select class="clay-input" id="new-solution-safety" name="safety_level" required>
                    <option value="review_required" @selected(old('safety_level', 'review_required') === 'review_required')>Perlu ditinjau</option>
                    <option value="safe" @selected(old('safety_level') === 'safe')>Aman digunakan</option>
                </select>
            </div>
            <div>
                <label class="clay-label" for="new-solution-review">Status tinjauan</label>
                <select class="clay-input" id="new-solution-review" name="review_status" required>
                    <option value="pending" @selected(old('review_status', 'pending') === 'pending')>Menunggu tinjauan</option>
                    <option value="approved" @selected(old('review_status') === 'approved')>Disetujui setelah ditinjau</option>
                    <option value="rejected" @selected(old('review_status') === 'rejected')>Tidak disetujui</option>
                </select>
            </div>
            <div class="md:col-span-2">
                <label class="clay-check-pill">
                    <input type="hidden" name="is_active" value="0">
                    <input class="size-4 rounded border-0 text-[#0284C7]" type="checkbox" name="is_active" value="1" @checked(old('is_active'))>
                    <span>Tampilkan pada hasil konsultasi</span>
                </label>
            </div>
            <div class="md:col-span-2">
                <label class="clay-check-pill items-start">
                    <input class="mt-1 size-4 rounded border-0 text-[#0284C7]" type="checkbox" name="technical_reviewed" value="1" @checked(old('technical_reviewed'))>
                    <span>Saya memastikan panduan ini sudah ditinjau teknisi yang kompeten.</span>
                </label>
            </div>
            <div class="md:col-span-2">
                <button class="clay-btn clay-btn-primary h-12 px-6 text-sm" type="submit">
                    <x-clay.icon name="plus" class="size-4" />
                    <span>Simpan solusi</span>
                </button>
            </div>
        </form>
    </section>

    <section class="space-y-4" aria-labelledby="solutions-heading">
        <div>
            <h2 id="solutions-heading" class="text-xl font-extrabold">Daftar solusi</h2>
            <p class="mt-1 text-sm text-[#475569]">Hanya solusi aktif, disetujui, dan dinyatakan aman yang akan ditampilkan pada konsultasi baru.</p>
        </div>
        <div class="h-[32rem] max-h-[65vh] space-y-3 overflow-y-auto overscroll-contain rounded-[24px] border border-white/75 bg-slate-100/35 p-2 sm:p-3" tabindex="0" aria-label="Daftar solusi yang dapat digulir">
            @forelse ($solutions as $solution)
                <article class="glass-card-dense rounded-[22px] p-4 sm:p-5">
                    <div class="flex flex-wrap items-start justify-between gap-4">
                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <x-clay.badge :variant="$solution->is_active && $solution->review_status === 'approved' && $solution->safety_level === 'safe' ? 'success' : 'neutral'">{{ $solution->is_active && $solution->review_status === 'approved' && $solution->safety_level === 'safe' ? 'Tampil ke user' : 'Belum ditampilkan' }}</x-clay.badge>
                                <span class="text-xs font-semibold text-[#64748B]">{{ $solution->review_status === 'approved' ? 'Disetujui' : ($solution->review_status === 'rejected' ? 'Tidak disetujui' : 'Menunggu tinjauan') }}</span>
                                <span class="text-xs font-semibold text-[#64748B]">{{ $solution->safety_level === 'safe' ? 'Aman' : 'Perlu ditinjau' }}</span>
                            </div>
                            <h3 class="mt-3 font-display font-extrabold text-[#1E293B]">{{ $solution->title }}</h3>
                            <p class="mt-1 text-xs font-semibold text-[#64748B]">{{ $solution->damageHypothesis?->code }} · {{ $solution->damageHypothesis?->name ?? 'Kerusakan tidak tersedia' }}</p>
                            <p class="mt-3 whitespace-pre-line text-sm leading-relaxed text-[#334155]">{{ $solution->instructions }}</p>
                            @if ($solution->review_notes)
                                <p class="mt-3 rounded-[16px] border border-amber-100 bg-amber-50/70 p-3 text-xs leading-relaxed text-amber-950"><span class="font-bold">Catatan tinjauan:</span> {{ $solution->review_notes }}</p>
                            @endif
                        </div>
                        <button class="clay-btn clay-btn-secondary h-11 shrink-0 px-4 text-sm" type="button" data-modal-open="edit-solution-{{ $solution->id }}">
                            <x-clay.icon name="edit" class="size-4" />
                            <span>Edit solusi</span>
                        </button>
                    </div>
                </article>
            @empty
                <p class="glass-card-dense p-6 text-sm text-[#475569]">Belum ada solusi. Tambahkan solusi pada formulir di atas.</p>
            @endforelse
        </div>

        @foreach ($solutions as $solution)
            <x-clay.modal id="edit-solution-{{ $solution->id }}" title="Edit solusi" subtitle="Pastikan panduan aman sebelum menyetujuinya atau menampilkannya ke user.">
                <form class="grid gap-5 sm:grid-cols-2" method="POST" action="{{ route('admin.solutions.update', $solution) }}">
                    @csrf @method('PUT')
                    <div>
                        <label class="clay-label" for="solution-{{ $solution->id }}-damage">Untuk kerusakan</label>
                        <select class="clay-input" id="solution-{{ $solution->id }}-damage" name="damage_hypothesis_id" required>
                            @foreach ($damages as $damage)
                                <option value="{{ $damage->id }}" @selected((int) $solution->damage_hypothesis_id === (int) $damage->id)>{{ $damage->code }} · {{ $damage->name }}</option>
                            @endforeach
                            @if ($solution->damageHypothesis && ! $damages->contains('id', $solution->damage_hypothesis_id))
                                <option value="{{ $solution->damage_hypothesis_id }}" selected>{{ $solution->damageHypothesis->code }} · {{ $solution->damageHypothesis->name }} (nonaktif)</option>
                            @endif
                        </select>
                    </div>
                    <div>
                        <label class="clay-label" for="solution-{{ $solution->id }}-title">Judul panduan</label>
                        <input class="clay-input" id="solution-{{ $solution->id }}-title" name="title" maxlength="160" value="{{ $solution->title }}" required>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="clay-label" for="solution-{{ $solution->id }}-instructions">Isi panduan</label>
                        <textarea class="clay-input min-h-32" id="solution-{{ $solution->id }}-instructions" name="instructions" maxlength="10000" required>{{ $solution->instructions }}</textarea>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="clay-label" for="solution-{{ $solution->id }}-review-notes">Catatan tinjauan dari dataset</label>
                        <textarea class="clay-input min-h-24" id="solution-{{ $solution->id }}-review-notes" name="review_notes" maxlength="3000">{{ $solution->review_notes }}</textarea>
                    </div>
                    <div>
                        <label class="clay-label" for="solution-{{ $solution->id }}-safety">Keamanan panduan</label>
                        <select class="clay-input" id="solution-{{ $solution->id }}-safety" name="safety_level" required>
                            <option value="review_required" @selected($solution->safety_level === 'review_required')>Perlu ditinjau</option>
                            <option value="safe" @selected($solution->safety_level === 'safe')>Aman digunakan</option>
                        </select>
                    </div>
                    <div>
                        <label class="clay-label" for="solution-{{ $solution->id }}-review">Status tinjauan</label>
                        <select class="clay-input" id="solution-{{ $solution->id }}-review" name="review_status" required>
                            <option value="pending" @selected($solution->review_status === 'pending')>Menunggu tinjauan</option>
                            <option value="approved" @selected($solution->review_status === 'approved')>Disetujui setelah ditinjau</option>
                            <option value="rejected" @selected($solution->review_status === 'rejected')>Tidak disetujui</option>
                        </select>
                    </div>
                    <div class="sm:col-span-2 space-y-3">
                        <label class="clay-check-pill">
                            <input type="hidden" name="is_active" value="0">
                            <input class="size-4 rounded border-0 text-[#0284C7]" type="checkbox" name="is_active" value="1" @checked($solution->is_active)>
                            <span>Tampilkan pada hasil konsultasi</span>
                        </label>
                        <label class="clay-check-pill items-start">
                            <input class="mt-1 size-4 rounded border-0 text-[#0284C7]" type="checkbox" name="technical_reviewed" value="1">
                            <span>Saya memastikan panduan ini sudah ditinjau teknisi yang kompeten.</span>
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
                <form class="mt-3 flex justify-end border-t border-white/70 pt-3" method="POST" action="{{ route('admin.solutions.destroy', $solution) }}" data-confirm-message="Hapus solusi {{ $solution->title }}? Snapshot solusi pada hasil konsultasi lama tetap tersimpan.">
                    @csrf @method('DELETE')
                    <button class="clay-btn clay-btn-secondary h-11 px-4 text-sm text-rose-800" type="submit">Hapus solusi</button>
                </form>
            </x-clay.modal>
        @endforeach
    </section>
</section>
@endsection
