<?php

namespace App\Services;

use App\Models\DamageHypothesis;
use App\Models\DiagnosisSession;
use App\Models\DamageSymptomRule;
use App\Models\ForwardChainingRule;
use App\Models\Symptom;
use App\Models\User;
use App\Support\AnswerScaleLabel;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class DiagnosisService
{
    public function __construct(
        private readonly CertaintyFactorCalculator $calculator,
        private readonly ForwardChainingEngine $forwardChainingEngine,
        private readonly ConsultationSymptomPresenter $symptomPresenter,
        private readonly AnswerScaleLabel $answerScaleLabel,
    ) {}

    public function start(User $user): DiagnosisSession
    {
        $hasActiveRules = DamageSymptomRule::query()
            ->where('is_active', true)
            ->whereHas('symptom', fn ($query) => $query->where('is_active', true))
            ->whereHas('damageHypothesis', fn ($query) => $query
                ->where('is_active', true)
                ->whereHas('hardwareComponent', fn ($componentQuery) => $componentQuery->where('is_active', true)))
            ->exists();

        if (! $hasActiveRules) {
            throw ValidationException::withMessages([
                'consultation' => 'Konsultasi belum tersedia. Admin perlu menambahkan gejala pada kerusakan terlebih dahulu.',
            ]);
        }

        return $user->diagnosisSessions()->create([
            'status' => 'in_progress',
            'started_at' => now(),
        ]);
    }

    /**
     * @param list<int|string> $selectedSymptomIds
     * @param array<int|string, int|float|string> $answerValuesBySymptomId
     */
    public function submit(
        DiagnosisSession $session,
        User $user,
        array $selectedSymptomIds,
        array $answerValuesBySymptomId,
    ): DiagnosisSession
    {
        return DB::transaction(function () use ($session, $user, $selectedSymptomIds, $answerValuesBySymptomId): DiagnosisSession {
            $lockedSession = DiagnosisSession::query()
                ->whereBelongsTo($user)
                ->lockForUpdate()
                ->findOrFail($session->id);

            if ($lockedSession->status !== 'in_progress') {
                throw ValidationException::withMessages([
                    'answers' => 'Konsultasi ini sudah dikirim dan tidak dapat diubah.',
                ]);
            }

            $allowedSymptomIds = DamageSymptomRule::query()
                ->where('is_active', true)
                ->whereHas('symptom', fn ($query) => $query->where('is_active', true))
                ->whereHas('damageHypothesis', fn ($query) => $query
                    ->where('is_active', true)
                    ->whereHas('hardwareComponent', fn ($componentQuery) => $componentQuery->where('is_active', true)))
                ->pluck('symptom_id')
                ->unique()
                ->map(fn ($id): int => (int) $id);
            $normalizedSymptomIds = collect($selectedSymptomIds)
                ->map(fn (int|string $symptomId): int => (int) $symptomId)
                ->unique()
                ->values();

            foreach ($normalizedSymptomIds as $symptomId) {
                if (! $allowedSymptomIds->contains($symptomId)) {
                    throw ValidationException::withMessages([
                        'selected_symptoms' => 'Pilihan memuat gejala yang tidak lagi tersedia untuk konsultasi.',
                    ]);
                }
            }

            $normalizedAnswerValues = [];

            foreach ($answerValuesBySymptomId as $symptomId => $answerValue) {
                if (! is_numeric($symptomId) || ! is_scalar($answerValue) || ! is_numeric($answerValue)) {
                    throw ValidationException::withMessages([
                        'answers' => 'Pilih tingkat pengalaman untuk setiap gejala yang dicentang.',
                    ]);
                }

                $normalizedAnswerValues[(int) $symptomId] = number_format((float) $answerValue, 1, '.', '');
            }

            $selectedSymptomKeys = $normalizedSymptomIds->sort()->values()->all();
            $answerSymptomKeys = collect(array_keys($normalizedAnswerValues))->sort()->values()->all();

            if ($selectedSymptomKeys !== $answerSymptomKeys) {
                throw ValidationException::withMessages([
                    'answers' => 'Pilih satu tingkat pengalaman untuk setiap gejala yang dicentang.',
                ]);
            }

            $cfUserBySymptomId = [];
            $answerLabelBySymptomId = [];

            foreach ($normalizedAnswerValues as $symptomId => $answerValue) {
                $cfUser = $this->answerScaleLabel->value($answerValue);

                if ($cfUser === null) {
                    throw ValidationException::withMessages([
                        'answers' => 'Salah satu tingkat pengalaman tidak dikenal. Pilih kembali jawaban yang tersedia.',
                    ]);
                }

                $cfUserBySymptomId[$symptomId] = $cfUser;
                $answerLabelBySymptomId[$symptomId] = $this->answerScaleLabel->display($answerValue);
            }

            $selectedSymptoms = Symptom::query()
                ->whereIn('id', $normalizedSymptomIds->all())
                ->orderBy('code')
                ->get()
                ->keyBy('id');

            foreach ($selectedSymptoms as $symptom) {
                $lockedSession->answers()->create([
                    'symptom_id' => $symptom->id,
                    'label_snapshot' => $answerLabelBySymptomId[$symptom->id],
                    'cf_user' => $cfUserBySymptomId[$symptom->id],
                    'question_snapshot' => $this->symptomPresenter->label($symptom->code, $symptom->question),
                ]);
            }

            $initialFacts = $selectedSymptoms
                ->map(fn (Symptom $symptom): array => [
                    'id' => (int) $symptom->id,
                    'code' => $symptom->code,
                    'label' => $this->symptomPresenter->label($symptom->code, $symptom->question),
                    'cf_user' => (float) $cfUserBySymptomId[$symptom->id],
                ])
                ->values()
                ->all();
            $activeForwardRules = ForwardChainingRule::query()
                ->where('is_active', true)
                ->with(['conditions.symptom', 'conclusionSymptom'])
                ->orderBy('id')
                ->get()
                ->filter(fn (ForwardChainingRule $rule): bool => $rule->conclusionSymptom?->is_active
                    && $rule->conditions->isNotEmpty()
                    && $rule->conditions->every(fn ($condition): bool => $condition->symptom?->is_active))
                ->map(fn (ForwardChainingRule $rule): array => [
                    'id' => (int) $rule->id,
                    'condition_operator' => $rule->condition_operator,
                    'condition_symptom_ids' => $rule->conditions
                        ->sortBy(fn ($condition): string => $condition->symptom->code)
                        ->pluck('symptom_id')
                        ->map(fn ($symptomId): int => (int) $symptomId)
                        ->values()
                        ->all(),
                    'conclusion_symptom_id' => (int) $rule->conclusion_symptom_id,
                    'conclusion_code' => $rule->conclusionSymptom->code,
                    'conclusion_label' => $this->symptomPresenter->label(
                        $rule->conclusionSymptom->code,
                        $rule->conclusionSymptom->question,
                    ),
                    'cf_expert' => (float) $rule->cf_expert,
                ])
                ->values()
                ->all();
            $forwardChainingTrace = $this->forwardChainingEngine->derive($initialFacts, $activeForwardRules);
            $inferredSymptomIds = collect($forwardChainingTrace['new_facts'])
                ->pluck('id')
                ->map(fn ($symptomId): int => (int) $symptomId)
                ->all();

            foreach ($forwardChainingTrace['new_facts'] as $fact) {
                $cfUserBySymptomId[$fact['id']] = $fact['cf_user'];
            }

            $allEvidenceSymptomIds = array_values(array_unique([
                ...$normalizedSymptomIds->all(),
                ...$inferredSymptomIds,
            ]));
            $rules = DamageSymptomRule::query()
                ->whereIn('symptom_id', $allEvidenceSymptomIds)
                ->where('is_active', true)
                ->with(['symptom', 'damageHypothesis.hardwareComponent'])
                ->get()
                ->filter(fn (DamageSymptomRule $rule): bool => $rule->damageHypothesis?->is_active
                    && $rule->damageHypothesis?->hardwareComponent?->is_active)
                ->sortBy(fn (DamageSymptomRule $rule): string => $rule->symptom->code.'|'.$rule->damageHypothesis->code)
                ->values();

            $contributionsByDamage = [];

            foreach ($rules as $rule) {
                $contributionsByDamage[$rule->damage_hypothesis_id][] = [
                    'rule' => $rule,
                    'cf_user' => $cfUserBySymptomId[$rule->symptom_id],
                    'is_inferred' => in_array((int) $rule->symptom_id, $inferredSymptomIds, true),
                    'cf_evidence' => $this->calculator->calculateEvidence(
                        $cfUserBySymptomId[$rule->symptom_id],
                        (float) $rule->cf_expert,
                    ),
                ];
            }

            $computedResults = [];

            foreach ($contributionsByDamage as $damageId => $contributions) {
                $combined = $this->calculator->combine(array_column($contributions, 'cf_evidence'));
                $damage = DamageHypothesis::query()->findOrFail($damageId);

                $computedResults[] = [
                    'damage' => $damage,
                    'contributions' => $contributions,
                    'calculation' => $combined,
                    'rank' => null,
                ];
            }

            usort($computedResults, function (array $left, array $right): int {
                $leftValue = $left['calculation']['cf'] ?? -2.0;
                $rightValue = $right['calculation']['cf'] ?? -2.0;

                return $rightValue <=> $leftValue
                    ?: strcmp($left['damage']->code, $right['damage']->code);
            });

            $rank = 1;

            foreach ($computedResults as &$computedResult) {
                if ($computedResult['calculation']['status'] === 'combined'
                    && $computedResult['calculation']['cf'] > 0.0) {
                    $computedResult['rank'] = $rank++;
                }
            }
            unset($computedResult);

            $hasPositiveResult = false;
            $hasConflict = false;

            foreach ($computedResults as $computedResult) {
                $calculation = $computedResult['calculation'];
                $status = $calculation['status'] === 'conflict'
                    ? 'conflict'
                    : ($calculation['cf'] > 0.0 ? 'positive' : 'not_positive');
                $hasPositiveResult = $hasPositiveResult || $status === 'positive';
                $hasConflict = $hasConflict || $status === 'conflict';

                $result = $lockedSession->results()->create([
                    'damage_hypothesis_id' => $computedResult['damage']->id,
                    'damage_snapshot' => $computedResult['damage']->name,
                    'cf_final' => $calculation['cf'],
                    'rank' => $computedResult['rank'],
                    'result_status' => $status,
                ]);

                foreach ($calculation['steps'] as $index => $step) {
                    $contribution = $computedResult['contributions'][$index];
                    $rule = $contribution['rule'];

                    $expertCf = (float) $rule->cf_expert;

                    $result->evidence()->create([
                        'symptom_id' => $rule->symptom_id,
                        'symptom_snapshot' => $this->symptomPresenter->label($rule->symptom->code, $rule->symptom->question),
                        'cf_user' => $contribution['cf_user'],
                        'mb' => max($expertCf, 0.0),
                        'md' => max(-$expertCf, 0.0),
                        'cf_expert' => $rule->cf_expert,
                        'cf_evidence' => $step['contribution'],
                        'is_inferred' => $contribution['is_inferred'],
                        'step_order' => $step['order'],
                        'combined_before' => $step['previous'],
                        'combined_after' => $step['combined'],
                        'step_status' => $step['formula'],
                    ]);
                }

                if ($status === 'positive') {
                    $solutions = $computedResult['damage']->solutions()
                        ->where('is_active', true)
                        ->where('review_status', 'approved')
                        ->where('safety_level', 'safe')
                        ->get()
                        ->reject(fn ($solution): bool => stripos($solution->instructions, 'jumper') !== false);

                    foreach ($solutions as $solution) {
                        $result->solutionSnapshots()->create([
                            'solution_id' => $solution->id,
                            'title_snapshot' => $solution->title,
                            'instructions_snapshot' => $solution->instructions,
                            'safety_snapshot' => $solution->safety_level,
                        ]);
                    }
                }
            }

            $outcomeStatus = $hasPositiveResult
                ? 'completed'
                : ($hasConflict ? 'conflict' : 'insufficient_information');

            $lockedSession->update([
                'status' => 'completed',
                'outcome_status' => $outcomeStatus,
                'forward_chaining_trace' => $forwardChainingTrace,
                'submitted_at' => now(),
            ]);

            return $lockedSession->refresh();
        });
    }
}
