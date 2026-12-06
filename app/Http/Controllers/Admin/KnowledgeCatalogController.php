<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DamageHypothesis;
use App\Models\HardwareComponent;
use App\Models\KnowledgeAuditLog;
use App\Models\Symptom;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Contracts\View\View;

class KnowledgeCatalogController extends Controller
{
    public function index(): View
    {
        return view('admin.catalog.index', [
            'components' => HardwareComponent::query()->withCount('damageHypotheses')->orderBy('code')->get(),
            'damages' => DamageHypothesis::query()->with('hardwareComponent')->withCount('knowledgeRules')->orderBy('code')->get(),
            'symptoms' => Symptom::query()->withCount('knowledgeRules')->orderBy('code')->get(),
        ]);
    }

    public function storeComponent(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:20', 'unique:hardware_components,code'],
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:3000'],
        ]);
        $component = HardwareComponent::query()->create([...$validated, 'is_active' => true]);
        $this->audit($request, 'hardware_component.created', 'hardware_component', $component->id, null, $component->only(['code', 'name', 'description', 'is_active']));

        return back()->with('status', 'Komponen hardware berhasil ditambahkan.');
    }

    public function updateComponent(Request $request, HardwareComponent $component): RedirectResponse
    {
        abort_if($this->componentHasPublishedUse($component), 409, 'Komponen sudah dipakai knowledge base published/retired. Buat kode baru untuk menjaga histori.');
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:20', Rule::unique('hardware_components', 'code')->ignore($component->id)],
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:3000'],
            'is_active' => ['required', 'boolean'],
        ]);
        abort_if(! $validated['is_active'] && $component->damageHypotheses()->where('is_active', true)->exists(), 422, 'Nonaktifkan hipotesis aktif sebelum menonaktifkan komponen.');
        $before = $component->only(array_keys($validated));
        $component->update($validated);
        $this->audit($request, 'hardware_component.updated', 'hardware_component', $component->id, $before, $component->only(array_keys($validated)));

        return back()->with('status', 'Komponen berhasil diperbarui.');
    }

    public function storeDamage(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:20', 'unique:damage_hypotheses,code'],
            'hardware_component_id' => ['required', 'integer', Rule::exists('hardware_components', 'id')->where('is_active', true)],
            'name' => ['required', 'string', 'max:160'],
            'description' => ['nullable', 'string', 'max:3000'],
        ]);
        $damage = DamageHypothesis::query()->create([...$validated, 'scope' => 'hardware', 'is_active' => true]);
        $this->audit($request, 'damage_hypothesis.created', 'damage_hypothesis', $damage->id, null, $damage->only(['code', 'hardware_component_id', 'name', 'description', 'scope', 'is_active']));

        return back()->with('status', 'Hipotesis hardware berhasil ditambahkan.');
    }

    public function updateDamage(Request $request, DamageHypothesis $damage): RedirectResponse
    {
        abort_if($this->damageHasPublishedUse($damage), 409, 'Hipotesis sudah dipakai knowledge base published/retired. Buat kode baru untuk menjaga histori.');
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:20', Rule::unique('damage_hypotheses', 'code')->ignore($damage->id)],
            'hardware_component_id' => ['required', 'integer', Rule::exists('hardware_components', 'id')->where('is_active', true)],
            'name' => ['required', 'string', 'max:160'],
            'description' => ['nullable', 'string', 'max:3000'],
            'is_active' => ['required', 'boolean'],
        ]);
        $before = $damage->only(array_keys($validated));
        $damage->update([...$validated, 'scope' => 'hardware']);
        $this->audit($request, 'damage_hypothesis.updated', 'damage_hypothesis', $damage->id, $before, $damage->only([...array_keys($validated), 'scope']));

        return back()->with('status', 'Hipotesis hardware berhasil diperbarui.');
    }

    public function storeSymptom(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:20', 'unique:symptoms,code'],
            'question' => ['required', 'string', 'max:255'],
            'explanation' => ['nullable', 'string', 'max:3000'],
        ]);
        $symptom = Symptom::query()->create([...$validated, 'is_active' => true]);
        $this->audit($request, 'symptom.created', 'symptom', $symptom->id, null, $symptom->only(['code', 'question', 'explanation', 'is_active']));

        return back()->with('status', 'Gejala berhasil ditambahkan.');
    }

    public function updateSymptom(Request $request, Symptom $symptom): RedirectResponse
    {
        abort_if($this->symptomHasPublishedUse($symptom), 409, 'Gejala sudah dipakai knowledge base published/retired. Buat kode baru untuk menjaga histori.');
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:20', Rule::unique('symptoms', 'code')->ignore($symptom->id)],
            'question' => ['required', 'string', 'max:255'],
            'explanation' => ['nullable', 'string', 'max:3000'],
            'is_active' => ['required', 'boolean'],
        ]);
        $before = $symptom->only(array_keys($validated));
        $symptom->update($validated);
        $this->audit($request, 'symptom.updated', 'symptom', $symptom->id, $before, $symptom->only(array_keys($validated)));

        return back()->with('status', 'Gejala berhasil diperbarui.');
    }

    private function componentHasPublishedUse(HardwareComponent $component): bool
    {
        return DamageHypothesis::query()
            ->whereBelongsTo($component)
            ->whereHas('knowledgeRules.version', fn ($query) => $query->whereIn('status', ['published', 'retired']))
            ->exists();
    }

    private function damageHasPublishedUse(DamageHypothesis $damage): bool
    {
        return $damage->knowledgeRules()
            ->whereHas('version', fn ($query) => $query->whereIn('status', ['published', 'retired']))
            ->exists();
    }

    private function symptomHasPublishedUse(Symptom $symptom): bool
    {
        return $symptom->knowledgeRules()
            ->whereHas('version', fn ($query) => $query->whereIn('status', ['published', 'retired']))
            ->exists();
    }

    /** @param array<string, mixed>|null $before
     *  @param array<string, mixed> $after
     */
    private function audit(Request $request, string $action, string $entityType, int $entityId, ?array $before, array $after): void
    {
        KnowledgeAuditLog::query()->create([
            'actor_id' => $request->user()->id,
            'action' => $action,
            'entity_type' => $entityType,
            'entity_id' => $entityId,
            'before_json' => $before,
            'after_json' => $after,
            'reason' => 'Perubahan katalog dilakukan oleh admin.',
        ]);
    }
}
