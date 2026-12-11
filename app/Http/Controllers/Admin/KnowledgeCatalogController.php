<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DamageHypothesis;
use App\Models\DamageSymptomRule;
use App\Models\HardwareComponent;
use App\Models\Symptom;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class KnowledgeCatalogController extends Controller
{
    public function index(): RedirectResponse
    {
        return redirect()->route('admin.components.index');
    }

    public function components(): View
    {
        return view('admin.catalog.index', [
            'module' => 'components',
            'components' => HardwareComponent::query()->withCount('damageHypotheses')->orderBy('code')->get(),
        ]);
    }

    public function damages(): View
    {
        return view('admin.catalog.index', [
            'module' => 'damages',
            'components' => HardwareComponent::query()->where('is_active', true)->orderBy('code')->get(),
            'damages' => DamageHypothesis::query()
                ->with(['hardwareComponent', 'symptomRules.symptom'])
                ->withCount(['symptomRules as symptoms_count' => fn ($query) => $query->where('is_active', true)])
                ->orderBy('code')
                ->get(),
            'symptoms' => Symptom::query()->where('is_active', true)->orderBy('code')->get(),
        ]);
    }

    public function symptoms(): View
    {
        return view('admin.catalog.index', [
            'module' => 'symptoms',
            'symptoms' => Symptom::query()->withCount('damageSymptomRules')->orderBy('code')->get(),
        ]);
    }

    public function storeComponent(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:20', 'unique:hardware_components,code'],
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:3000'],
        ]);

        HardwareComponent::query()->create([...$validated, 'is_active' => true]);

        return back()->with('status', 'Komponen berhasil ditambahkan.');
    }

    public function updateComponent(Request $request, HardwareComponent $component): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:20', Rule::unique('hardware_components', 'code')->ignore($component->id)],
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:3000'],
            'is_active' => ['required', 'boolean'],
        ]);

        if (! $validated['is_active'] && $component->damageHypotheses()->where('is_active', true)->exists()) {
            throw ValidationException::withMessages([
                'is_active' => 'Nonaktifkan kerusakan aktif pada komponen ini terlebih dahulu.',
            ]);
        }

        $component->update($validated);

        return back()->with('status', 'Komponen berhasil diperbarui.');
    }

    public function destroyComponent(HardwareComponent $component): RedirectResponse
    {
        if ($component->damageHypotheses()->exists()) {
            throw ValidationException::withMessages([
                'component' => 'Komponen masih memiliki data kerusakan. Hapus data kerusakan terkait terlebih dahulu.',
            ]);
        }

        $component->delete();

        return back()->with('status', 'Komponen berhasil dihapus.');
    }

    public function storeDamage(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:20', 'unique:damage_hypotheses,code'],
            'hardware_component_id' => ['required', 'integer', Rule::exists('hardware_components', 'id')->where('is_active', true)],
            'name' => ['required', 'string', 'max:160'],
            'description' => ['nullable', 'string', 'max:3000'],
        ]);

        DamageHypothesis::query()->create([...$validated, 'is_active' => true]);

        return back()->with('status', 'Kerusakan berhasil ditambahkan. Tambahkan gejala pada kartu kerusakan tersebut.');
    }

    public function updateDamage(Request $request, DamageHypothesis $damage): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:20', Rule::unique('damage_hypotheses', 'code')->ignore($damage->id)],
            'hardware_component_id' => ['required', 'integer', Rule::exists('hardware_components', 'id')->where('is_active', true)],
            'name' => ['required', 'string', 'max:160'],
            'description' => ['nullable', 'string', 'max:3000'],
            'is_active' => ['required', 'boolean'],
        ]);

        $damage->update($validated);

        if (! $validated['is_active']) {
            $damage->symptomRules()->update(['is_active' => false]);
        }

        return back()->with('status', 'Kerusakan berhasil diperbarui.');
    }

    public function destroyDamage(DamageHypothesis $damage): RedirectResponse
    {
        if ($damage->symptomRules()->exists()) {
            throw ValidationException::withMessages([
                'damage' => 'Kerusakan masih memiliki gejala. Lepaskan hubungan gejala terlebih dahulu.',
            ]);
        }

        if ($damage->solutions()->exists()) {
            throw ValidationException::withMessages([
                'damage' => 'Kerusakan masih memiliki solusi. Hapus solusi terkait terlebih dahulu.',
            ]);
        }

        $damage->delete();

        return back()->with('status', 'Data kerusakan berhasil dihapus. Snapshot hasil konsultasi lama tetap tersimpan.');
    }

    public function storeSymptom(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:20', 'unique:symptoms,code'],
            'question' => ['required', 'string', 'max:255'],
            'explanation' => ['nullable', 'string', 'max:3000'],
        ]);

        Symptom::query()->create([...$validated, 'is_active' => true]);

        return back()->with('status', 'Gejala berhasil ditambahkan. Hubungkan gejala ke satu atau beberapa kerusakan.');
    }

    public function updateSymptom(Request $request, Symptom $symptom): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:20', Rule::unique('symptoms', 'code')->ignore($symptom->id)],
            'question' => ['required', 'string', 'max:255'],
            'explanation' => ['nullable', 'string', 'max:3000'],
            'is_active' => ['required', 'boolean'],
        ]);

        $symptom->update($validated);

        if (! $validated['is_active']) {
            $symptom->damageSymptomRules()->update(['is_active' => false]);
        }

        return back()->with('status', 'Gejala berhasil diperbarui.');
    }

    public function destroySymptom(Symptom $symptom): RedirectResponse
    {
        if ($symptom->damageSymptomRules()->exists()) {
            throw ValidationException::withMessages([
                'symptom' => 'Gejala masih terhubung ke kerusakan. Lepaskan hubungan tersebut terlebih dahulu.',
            ]);
        }

        if ($symptom->forwardChainingConditions()->exists() || $symptom->forwardChainingConclusions()->exists()) {
            throw ValidationException::withMessages([
                'symptom' => 'Gejala masih digunakan pada aturan gejala. Hapus atau ubah aturan terkait terlebih dahulu.',
            ]);
        }

        $symptom->delete();

        return back()->with('status', 'Gejala berhasil dihapus. Riwayat konsultasi lama tetap tersimpan sebagai snapshot.');
    }

    public function storeDamageSymptom(Request $request, DamageHypothesis $damage): RedirectResponse
    {
        $validated = $request->validate([
            'symptom_id' => ['required', 'integer', Rule::exists('symptoms', 'id')->where('is_active', true)],
            'cf_expert' => ['required', 'numeric', 'min:-1', 'max:1'],
        ]);

        if (! $damage->is_active || ! $damage->hardwareComponent?->is_active) {
            throw ValidationException::withMessages([
                'damage' => 'Aktifkan komponen dan kerusakan sebelum menambahkan gejala.',
            ]);
        }

        if ($damage->symptomRules()->where('symptom_id', $validated['symptom_id'])->exists()) {
            throw ValidationException::withMessages([
                'symptom_id' => 'Gejala ini sudah terhubung ke kerusakan tersebut.',
            ]);
        }

        $damage->symptomRules()->create([
            'symptom_id' => $validated['symptom_id'],
            'cf_expert' => $validated['cf_expert'],
            'is_active' => true,
        ]);

        return back()->with('status', 'Gejala berhasil dihubungkan ke kerusakan.');
    }

    public function updateDamageSymptom(Request $request, DamageHypothesis $damage, DamageSymptomRule $rule): RedirectResponse
    {
        abort_unless($rule->damage_hypothesis_id === $damage->id, 404);

        $validated = $request->validate([
            'cf_expert' => ['required', 'numeric', 'min:-1', 'max:1'],
            'is_active' => ['required', 'boolean'],
        ]);

        if ($validated['is_active'] && (! $damage->is_active || ! $damage->hardwareComponent?->is_active || ! $rule->symptom?->is_active)) {
            throw ValidationException::withMessages([
                'is_active' => 'Aktifkan komponen, kerusakan, dan gejala terlebih dahulu sebelum mengaktifkan hubungannya.',
            ]);
        }

        $rule->update($validated);

        return back()->with('status', 'Hubungan gejala dan kerusakan berhasil diperbarui.');
    }

    public function destroyDamageSymptom(DamageHypothesis $damage, DamageSymptomRule $rule): RedirectResponse
    {
        abort_unless($rule->damage_hypothesis_id === $damage->id, 404);
        $rule->delete();

        return back()->with('status', 'Gejala berhasil dilepas dari kerusakan.');
    }
}
