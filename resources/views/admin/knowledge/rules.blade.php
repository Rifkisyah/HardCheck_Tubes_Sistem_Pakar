@extends('layouts.app')

@section('title', 'Aturan CF · Admin')

@section('content')
<section class="space-y-7">
    <div>
        <a class="clay-btn clay-btn-secondary h-11 px-5 text-sm" href="{{ route('admin.knowledge.index') }}">
            <x-clay.icon name="arrow-left" class="size-4" />
            <span>Kembali ke Basis pengetahuan</span>
        </a>
        <p class="font-display mt-5 text-xs font-bold uppercase tracking-widest text-[#0284C7]">Draft {{ $version->version }}</p>
        <h1 class="mt-2 text-3xl font-extrabold tracking-tight sm:text-4xl">Aturan gejala dan kerusakan</h1>
        <p class="mt-2 max-w-3xl text-sm leading-relaxed text-[#475569]">CF pakar dihitung server sebagai MB − MD. Catat lokasi tabel/halaman sumber untuk setiap pasangan. Jangan memasukkan bobot yang tidak tervalidasi.</p>
    </div>

    <form class="glass-card-dense grid gap-5 p-6 sm:p-8 md:grid-cols-2" method="POST" action="{{ route('admin.knowledge.rules.store', $version) }}">
        @csrf
        <div class="md:col-span-2"><h2 class="text-xl font-extrabold">Tambah aturan</h2></div>
        <div>
            <label class="clay-label" for="damage_hypothesis_id">Hipotesis hardware</label>
            <select class="clay-input" id="damage_hypothesis_id" name="damage_hypothesis_id" required>
                <option value="">Pilih hipotesis</option>
                @foreach ($damages as $damage)<option value="{{ $damage->id }}" @selected(old('damage_hypothesis_id') == $damage->id)>{{ $damage->code }} — {{ $damage->name }}</option>@endforeach
            </select>
            @error('damage_hypothesis_id')<p class="mt-1.5 text-sm font-medium text-rose-700">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="clay-label" for="symptom_id">Gejala</label>
            <select class="clay-input" id="symptom_id" name="symptom_id" required>
                <option value="">Pilih gejala</option>
                @foreach ($symptoms as $symptom)<option value="{{ $symptom->id }}" @selected(old('symptom_id') == $symptom->id)>{{ $symptom->code }} — {{ $symptom->question }}</option>@endforeach
            </select>
            @error('symptom_id')<p class="mt-1.5 text-sm font-medium text-rose-700">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="clay-label" for="mb">MB</label>
            <input class="clay-input" id="mb" name="mb" type="number" min="0" max="1" step="0.01" value="{{ old('mb') }}" required>
            @error('mb')<p class="mt-1.5 text-sm font-medium text-rose-700">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="clay-label" for="md">MD</label>
            <input class="clay-input" id="md" name="md" type="number" min="0" max="1" step="0.01" value="{{ old('md') }}" required>
            @error('md')<p class="mt-1.5 text-sm font-medium text-rose-700">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="clay-label" for="knowledge_source_id">Sumber</label>
            <select class="clay-input" id="knowledge_source_id" name="knowledge_source_id" required>
                <option value="">Pilih sumber terdaftar</option>
                @foreach ($sources as $source)<option value="{{ $source->id }}" @selected(old('knowledge_source_id') == $source->id)>{{ $source->title }}</option>@endforeach
            </select>
            @error('knowledge_source_id')<p class="mt-1.5 text-sm font-medium text-rose-700">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="clay-label" for="source_locator">Lokasi di sumber</label>
            <input class="clay-input" id="source_locator" name="source_locator" placeholder="Contoh: Tabel 3, hlm. 15" value="{{ old('source_locator') }}" required>
            @error('source_locator')<p class="mt-1.5 text-sm font-medium text-rose-700">{{ $message }}</p>@enderror
        </div>
        <div class="flex flex-wrap items-center justify-between gap-4 border-t border-white/70 pt-5 md:col-span-2">
            <p class="text-sm text-[#475569]">Rentang MB/MD: 0–1. Pasangan gejala-hipotesis hanya boleh satu kali per versi.</p>
            <button class="clay-btn clay-btn-primary h-12 px-6 text-sm" type="submit">
                <x-clay.icon name="plus" class="size-4" />
                <span>Tambah aturan</span>
            </button>
        </div>
    </form>

    <div class="glass-card-dense overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[900px] text-left text-sm">
                <thead class="font-display bg-[#E5EEF5]/80 text-xs font-bold uppercase tracking-wider text-[#475569]">
                    <tr><th class="px-5 py-4">Hipotesis</th><th class="px-5 py-4">Gejala</th><th class="px-5 py-4">MB</th><th class="px-5 py-4">MD</th><th class="px-5 py-4">CF pakar</th><th class="px-5 py-4">Provenance</th><th class="px-5 py-4">Status</th><th class="px-5 py-4">Aksi</th></tr>
                </thead>
                <tbody class="divide-y divide-white/70">
                    @forelse ($version->knowledgeRules as $rule)
                        <tr>
                            <td class="px-5 py-4 font-medium">{{ $rule->damageHypothesis->code }} · {{ $rule->damageHypothesis->name }}</td>
                            <td class="px-5 py-4">{{ $rule->symptom->code }} · {{ $rule->symptom->question }}</td>
                            <td class="px-5 py-4">{{ $rule->mb }}</td>
                            <td class="px-5 py-4">{{ $rule->md }}</td>
                            <td class="font-display px-5 py-4 font-extrabold text-[#0284C7]">{{ $rule->cf_expert }}</td>
                            <td class="px-5 py-4">{{ $rule->knowledgeSource->title }}<br><span class="text-xs text-[#475569]">{{ $rule->source_locator }}</span></td>
                            <td class="px-5 py-4">
                                <x-clay.badge :variant="$rule->is_active ? 'success' : 'neutral'">{{ $rule->is_active ? 'Aktif' : 'Nonaktif' }}</x-clay.badge>
                            </td>
                            <td class="px-5 py-4">
                                <div class="flex flex-wrap items-center gap-2">
                                    <button class="clay-btn clay-btn-secondary h-11 px-4 text-xs" type="button" data-modal-open="edit-rule-{{ $rule->id }}">
                                        <x-clay.icon name="edit" class="size-3.5" />
                                        <span>Edit</span>
                                    </button>
                                    @if ($rule->is_active)
                                        <form
                                            method="POST"
                                            action="{{ route('admin.knowledge.rules.destroy', [$version, $rule]) }}"
                                            data-confirm-title="Nonaktifkan aturan?"
                                            data-confirm-message="Aturan {{ $rule->damageHypothesis->code }} · {{ $rule->symptom->code }} akan dinonaktifkan pada draft ini."
                                            data-confirm-label="Ya, nonaktifkan"
                                            data-confirm-variant="destructive"
                                        >
                                            @csrf @method('DELETE')
                                            <button class="clay-btn clay-btn-destructive h-11 px-4 text-xs" type="submit">
                                                <x-clay.icon name="power" class="size-3.5" />
                                                <span>Nonaktifkan</span>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td class="px-5 py-10 text-center text-[#475569]" colspan="8">Belum ada aturan pada draft ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @foreach ($version->knowledgeRules as $rule)
        <x-clay.modal
            id="edit-rule-{{ $rule->id }}"
            title="Edit aturan {{ $rule->damageHypothesis->code }} · {{ $rule->symptom->code }}"
            subtitle="Perbarui pasangan hipotesis, gejala, bobot MB/MD, dan lokasi sumber."
        >
            <form class="grid gap-5 sm:grid-cols-2" method="POST" action="{{ route('admin.knowledge.rules.update', [$version, $rule]) }}">
                @csrf @method('PUT')
                <div class="sm:col-span-2">
                    <label class="clay-label" for="rule-{{ $rule->id }}-damage">Hipotesis hardware</label>
                    <select class="clay-input" id="rule-{{ $rule->id }}-damage" name="damage_hypothesis_id" required>
                        @foreach ($damages as $damage)
                            <option value="{{ $damage->id }}" @selected($rule->damage_hypothesis_id === $damage->id)>{{ $damage->code }} · {{ $damage->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="sm:col-span-2">
                    <label class="clay-label" for="rule-{{ $rule->id }}-symptom">Gejala</label>
                    <select class="clay-input" id="rule-{{ $rule->id }}-symptom" name="symptom_id" required>
                        @foreach ($symptoms as $symptom)
                            <option value="{{ $symptom->id }}" @selected($rule->symptom_id === $symptom->id)>{{ $symptom->code }} · {{ $symptom->question }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="clay-label" for="rule-{{ $rule->id }}-mb">MB (0–1)</label>
                    <input class="clay-input" id="rule-{{ $rule->id }}-mb" type="number" name="mb" min="0" max="1" step="0.00001" value="{{ $rule->mb }}" required>
                </div>
                <div>
                    <label class="clay-label" for="rule-{{ $rule->id }}-md">MD (0–1)</label>
                    <input class="clay-input" id="rule-{{ $rule->id }}-md" type="number" name="md" min="0" max="1" step="0.00001" value="{{ $rule->md }}" required>
                </div>
                <div class="sm:col-span-2">
                    <label class="clay-label" for="rule-{{ $rule->id }}-source">Sumber</label>
                    <select class="clay-input" id="rule-{{ $rule->id }}-source" name="knowledge_source_id" required>
                        @foreach ($sources as $source)
                            <option value="{{ $source->id }}" @selected($rule->knowledge_source_id === $source->id)>{{ $source->title }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="sm:col-span-2">
                    <label class="clay-label" for="rule-{{ $rule->id }}-locator">Lokasi di sumber</label>
                    <input class="clay-input" id="rule-{{ $rule->id }}-locator" name="source_locator" value="{{ $rule->source_locator }}" required>
                </div>
                <div class="flex flex-wrap justify-end gap-3 border-t border-white/70 pt-5 sm:col-span-2">
                    <button class="clay-btn clay-btn-secondary h-11 px-5 text-sm" type="button" data-modal-close>Batal</button>
                    <button class="clay-btn clay-btn-primary h-11 px-6 text-sm" type="submit">
                        <x-clay.icon name="check" class="size-4" />
                        <span>Simpan perubahan</span>
                    </button>
                </div>
            </form>
        </x-clay.modal>
    @endforeach
</section>
@endsection
