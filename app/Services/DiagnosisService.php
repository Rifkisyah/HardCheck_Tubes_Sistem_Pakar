<?php

namespace App\Services;

use App\Models\DamageHypothesis;
use App\Models\DiagnosisSession;
use App\Models\KnowledgeBaseVersion;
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
        $version = KnowledgeBaseVersion::query()
            ->where('status', 'published')
            ->latest('published_at')
            ->first();

        if ($version === null) {
            throw ValidationException::withMessages([
                'knowledge_base' => 'Konsultasi belum tersedia. Silakan coba lagi nanti.',
            ]);
        }

        return $user->diagnosisSessions()->create([
            'knowledge_base_version_id' => $version->id,
            'status' => 'in_progress',
            'started_at' => now(),
        ]);
    }

    /**
     * @param list<int|string> $selectedSymptomIds
     * @param array<int|string, int|string> $answerOptionIdsBySymptomId
     */
    public function submit(
        DiagnosisSession $session,
        User $user,
        array $selectedSymptomIds,
        array $answerOptionIdsBySymptomId,
    ): DiagnosisSession
    {
        return DB::transaction(function () use ($session, $user, $selectedSymptomIds, $answerOptionIdsBySymptomId): DiagnosisSession {
            $lockedSession = DiagnosisSession::query()
                ->whereBelongsTo($user)
                ->lockForUpdate()
                ->with('version')
                ->findOrFail($session->id);

            if ($lockedSession->status !== 'in_progress') {
                throw ValidationException::withMessages([
                    'answers' => 'Konsultasi ini sudah dikirim dan tidak dapat diubah.',
                ]);
            }

            $version = $lockedSession->version;
            $allowedSymptomIds = $version->knowledgeRules()
                ->where('is_active', true)
                ->whereHas('symptom', fn ($query) => $query->where('is_active', true))
                ->whereHas('damageHypothesis', fn ($query) => $query
                    ->where('is_active', true)
                    ->where('scope', 'hardware'))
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
                        'selected_symptoms' => 'Pilihan memuat gejala yang tidak termasuk dalam versi konsultasi ini.',
                    ]);
                }
            }

            $normalizedAnswerOptionIds = [];

            foreach ($answerOptionIdsBySymptomId as $symptomId => $answerOptionId) {
                if (! is_numeric($symptomId) || ! is_numeric($answerOptionId)) {
                    throw ValidationException::withMessages([
                        'answers' => 'Pilih tingkat pengalaman untuk setiap gejala yang dicentang.',
                    ]);
                }

                $normalizedAnswerOptionIds[(int) $symptomId] = (int) $answerOptionId;
            }

            $selectedSymptomKeys = $normalizedSymptomIds->sort()->values()->all();
            $answerSymptomKeys = collect(array_keys($normalizedAnswerOptionIds))->sort()->values()->all();

            if ($selectedSymptomKeys !== $answerSymptomKeys) {
                throw ValidationException::withMessages([
                    'answers' => 'Pilih satu tingkat pengalaman untuk setiap gejala yang dicentang.',
                ]);
            }

            $answerOptionsById = $version->answerScaleOptions()
                ->whereIn('id', array_values($normalizedAnswerOptionIds))
                ->where('cf_user', '>', 0)
                ->get()
                ->keyBy('id');

            $hasInvalidAnswerOption = collect($normalizedAnswerOptionIds)
                ->contains(fn (int $answerOptionId): bool => ! $answerOptionsById->has($answerOptionId));

            if ($hasInvalidAnswerOption) {
                throw ValidationException::withMessages([
                    'answers' => 'Salah satu tingkat pengalaman tidak tersedia untuk konsultasi ini. Muat ulang halaman lalu pilih kembali.',
                ]);
            }

            $cfUserBySymptomId = [];
            $answerLabelBySymptomId = [];

            foreach ($normalizedAnswerOptionIds as $symptomId => $answerOptionId) {
                $answerOption = $answerOptionsById->get($answerOptionId);
                $cfUserBySymptomId[$symptomId] = (float) $answerOption->cf_user;
                $answerLabelBySymptomId[$symptomId] = $this->answerScaleLabel->display($answerOption);
            }

            $symptoms = $version->knowledgeRules()
                ->whereIn('symptom_id', $normalizedSymptomIds->all())
                ->with('symptom')
                ->get()
                ->pluck('symptom')
                ->filter()
                ->unique('id')
                ->keyBy('id');

            foreach ($symptoms as $symptom) {
                $lockedSession->answers()->create([
                    'symptom_id' => $symptom->id,
                    'label_snapshot' => $answerLabelBySymptomId[$symptom->id],
                    'cf_user' => $cfUserBySymptomId[$symptom->id],
                    'question_snapshot' => $this->symptomPresenter->label($symptom->code, $symptom->question),
                ]);
            }

            $rules = $version->knowledgeRules()
                ->where('is_active', true)
                ->whereIn('symptom_id', $normalizedSymptomIds->all())
                ->whereHas('damageHypothesis', fn ($query) => $query
                    ->where('is_active', true)
                    ->where('scope', 'hardware'))
                ->with(['symptom', 'damageHypothesis', 'knowledgeSource'])
                ->get()
                ->sortBy(fn ($rule): string => $rule->symptom->code.'|'.$rule->damageHypothesis->code)
                ->values();

            $contributionsByDamage = [];

            foreach ($rules as $rule) {
                $contributionsByDamage[$rule->damage_hypothesis_id][] = [
                    'rule' => $rule,
                    'cf_user' => $cfUserBySymptomId[$rule->symptom_id],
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

            $selectedSymptomFacts = $symptoms
                ->map(fn ($symptom): array => [
                    'code' => $symptom->code,
                    'label' => $this->symptomPresenter->label($symptom->code, $symptom->question),
                ])
                ->values()
                ->all();
            $forwardChainingRules = $rules
                ->map(fn ($rule): array => [
                    'symptom_code' => $rule->symptom->code,
                    'symptom_label' => $this->symptomPresenter->label($rule->symptom->code, $rule->symptom->question),
                    'damage_code' => $rule->damageHypothesis->code,
                    'damage_label' => $rule->damageHypothesis->name,
                    'cf_expert' => (float) $rule->cf_expert,
                    'source' => trim($rule->knowledgeSource->title.' '.($rule->source_locator ?? '')),
                ])
                ->values()
                ->all();
            $derivedDamageFacts = collect($computedResults)
                ->map(fn (array $computedResult): array => [
                    'code' => $computedResult['damage']->code,
                    'label' => $computedResult['damage']->name,
                    'cf_final' => (float) ($computedResult['calculation']['cf'] ?? 0.0),
                    'status' => $computedResult['calculation']['status'],
                ])
                ->values()
                ->all();
            $forwardChainingTrace = $this->forwardChainingEngine->derive(
                $selectedSymptomFacts,
                $forwardChainingRules,
                $derivedDamageFacts,
            );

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

                    $result->evidence()->create([
                        'symptom_id' => $rule->symptom_id,
                        'symptom_snapshot' => $this->symptomPresenter->label($rule->symptom->code, $rule->symptom->question),
                        'cf_user' => $contribution['cf_user'],
                        'mb' => $rule->mb,
                        'md' => $rule->md,
                        'cf_expert' => $rule->cf_expert,
                        'cf_evidence' => $step['contribution'],
                        'step_order' => $step['order'],
                        'combined_before' => $step['previous'],
                        'combined_after' => $step['combined'],
                        'step_status' => $step['formula'],
                        'source_snapshot' => trim($rule->knowledgeSource->title.' '.($rule->source_locator ?? '')),
                    ]);
                }

                if ($status === 'positive') {
                    $solutions = $computedResult['damage']->solutions()
                        ->where('knowledge_base_version_id', $version->id)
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
