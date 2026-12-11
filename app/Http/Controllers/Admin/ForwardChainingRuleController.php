<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ForwardChainingRule;
use App\Models\Symptom;
use App\Services\ConsultationSymptomPresenter;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ForwardChainingRuleController extends Controller
{
    public function index(ConsultationSymptomPresenter $symptomPresenter): View
    {
        return view('admin.forward-rules.index', [
            'symptomPresenter' => $symptomPresenter,
            'rules' => ForwardChainingRule::query()
                ->with(['conditions.symptom', 'conclusionSymptom'])
                ->orderBy('id')
                ->get(),
            'activeSymptoms' => Symptom::query()
                ->where('is_active', true)
                ->orderBy('code')
                ->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatedRuleData($request);

        DB::transaction(function () use ($validated): void {
            $rule = ForwardChainingRule::query()->create([
                'conclusion_symptom_id' => $validated['conclusion_symptom_id'],
                'condition_operator' => $validated['condition_operator'],
                'cf_expert' => $validated['cf_expert'],
                'signature' => $validated['signature'],
                'is_active' => $validated['is_active'],
            ]);

            $rule->conditions()->createMany(array_map(
                fn (int $symptomId): array => ['symptom_id' => $symptomId],
                $validated['condition_symptom_ids'],
            ));
        });

        return back()->with('status', 'Aturan gejala berhasil ditambahkan.');
    }

    public function update(Request $request, ForwardChainingRule $rule): RedirectResponse
    {
        $validated = $this->validatedRuleData($request, $rule);

        DB::transaction(function () use ($rule, $validated): void {
            $rule->update([
                'conclusion_symptom_id' => $validated['conclusion_symptom_id'],
                'condition_operator' => $validated['condition_operator'],
                'cf_expert' => $validated['cf_expert'],
                'signature' => $validated['signature'],
                'is_active' => $validated['is_active'],
            ]);

            $rule->conditions()->delete();
            $rule->conditions()->createMany(array_map(
                fn (int $symptomId): array => ['symptom_id' => $symptomId],
                $validated['condition_symptom_ids'],
            ));
        });

        return back()->with('status', 'Aturan gejala berhasil diperbarui.');
    }

    public function destroy(ForwardChainingRule $rule): RedirectResponse
    {
        $rule->delete();

        return back()->with('status', 'Aturan gejala berhasil dihapus.');
    }

    /**
     * @return array{
     *     condition_symptom_ids: list<int>,
     *     conclusion_symptom_id: int,
     *     condition_operator: 'and'|'or',
     *     cf_expert: numeric-string,
     *     is_active: bool,
     *     signature: string
     * }
     */
    private function validatedRuleData(Request $request, ?ForwardChainingRule $rule = null): array
    {
        $validated = $request->validate([
            'condition_symptom_ids' => ['required', 'array', 'min:1', 'max:20'],
            'condition_operator' => ['required', Rule::in(['and', 'or'])],
            'condition_symptom_ids.*' => [
                'required',
                'integer',
                'distinct',
                Rule::exists('symptoms', 'id')->where('is_active', true),
            ],
            'conclusion_symptom_id' => [
                'required',
                'integer',
                Rule::exists('symptoms', 'id')->where('is_active', true),
            ],
            'cf_expert' => ['required', 'numeric', 'min:0.01', 'max:1'],
            'is_active' => [$rule === null ? 'sometimes' : 'required', 'boolean'],
        ]);

        $conditionSymptomIds = collect($validated['condition_symptom_ids'])
            ->map(fn (int|string $symptomId): int => (int) $symptomId)
            ->sort()
            ->values()
            ->all();
        $conclusionSymptomId = (int) $validated['conclusion_symptom_id'];

        if (in_array($conclusionSymptomId, $conditionSymptomIds, true)) {
            throw ValidationException::withMessages([
                'conclusion_symptom_id' => 'Gejala kesimpulan harus berbeda dari gejala syarat.',
            ]);
        }

        $conditionOperator = $validated['condition_operator'];
        $signature = hash('sha256', $conclusionSymptomId.':'.$conditionOperator.':'.implode(',', $conditionSymptomIds));
        $duplicateQuery = ForwardChainingRule::query()->where('signature', $signature);

        if ($rule !== null) {
            $duplicateQuery->where('id', '!=', $rule->id);
        }

        if ($duplicateQuery->exists()) {
            throw ValidationException::withMessages([
                'condition_symptom_ids' => 'Kombinasi gejala dan kesimpulan ini sudah memiliki aturan.',
            ]);
        }

        $rules = ForwardChainingRule::query()
            ->when($rule !== null, fn ($query) => $query->where('id', '!=', $rule->id))
            ->with('conditions:id,forward_chaining_rule_id,symptom_id')
            ->get();
        $conclusionsByCondition = [];

        foreach ($rules as $existingRule) {
            foreach ($existingRule->conditions as $condition) {
                $conclusionsByCondition[$condition->symptom_id][] = (int) $existingRule->conclusion_symptom_id;
            }
        }

        $canReach = function (int $fromSymptomId, int $targetSymptomId, array &$visited = []) use (&$canReach, $conclusionsByCondition): bool {
            if ($fromSymptomId === $targetSymptomId) {
                return true;
            }

            if (isset($visited[$fromSymptomId])) {
                return false;
            }

            $visited[$fromSymptomId] = true;

            foreach ($conclusionsByCondition[$fromSymptomId] ?? [] as $nextSymptomId) {
                if ($canReach($nextSymptomId, $targetSymptomId, $visited)) {
                    return true;
                }
            }

            return false;
        };

        foreach ($conditionSymptomIds as $conditionSymptomId) {
            $visited = [];

            if ($canReach($conclusionSymptomId, $conditionSymptomId, $visited)) {
                throw ValidationException::withMessages([
                    'condition_symptom_ids' => 'Aturan ini membentuk putaran kesimpulan. Ubah gejala syarat atau kesimpulannya.',
                ]);
            }
        }

        return [
            'condition_symptom_ids' => $conditionSymptomIds,
            'conclusion_symptom_id' => $conclusionSymptomId,
            'condition_operator' => $conditionOperator,
            'cf_expert' => (string) $validated['cf_expert'],
            'is_active' => (bool) ($validated['is_active'] ?? true),
            'signature' => $signature,
        ];
    }
}
