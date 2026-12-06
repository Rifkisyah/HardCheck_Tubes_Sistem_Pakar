<?php

namespace App\Services;

use App\Models\AnswerScaleOption;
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
                'knowledge_base' => 'Konsultasi belum tersedia karena basis pengetahuan belum diterbitkan.',
            ]);
        }

        return $user->diagnosisSessions()->create([
            'knowledge_base_version_id' => $version->id,
            'status' => 'in_progress',
            'started_at' => now(),
        ]);
    }

    /** @param array<int|string, int|string|null> $submittedAnswers */
    public function submit(DiagnosisSession $session, User $user, array $submittedAnswers): DiagnosisSession
    {
        return DB::transaction(function () use ($session, $user, $submittedAnswers): DiagnosisSession {
            $lockedSession = DiagnosisSession::query()
                ->whereBelongsTo($user)
                ->lockForUpdate()
                ->with('version.answerScaleOptions')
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
            $scaleOptions = $version->answerScaleOptions->keyBy('id');
            $normalizedAnswers = [];

            foreach ($submittedAnswers as $symptomId => $optionId) {
                if (! is_numeric($symptomId) || $optionId === null || $optionId === '') {
                    continue;
                }

                $symptomId = (int) $symptomId;
                $optionId = (int) $optionId;
                $option = $scaleOptions->get($optionId);

                if (! $allowedSymptomIds->contains($symptomId) || ! $option instanceof AnswerScaleOption) {
                    throw ValidationException::withMessages([
                        'answers' => 'Jawaban memuat gejala atau pilihan yang tidak termasuk dalam versi konsultasi ini.',
                    ]);
                }

                $normalizedAnswers[$symptomId] = $option;
            }

            $symptoms = $version->knowledgeRules()
                ->whereIn('symptom_id', array_keys($normalizedAnswers))
                ->with('symptom')
                ->get()
                ->pluck('symptom')
                ->filter()
                ->unique('id')
                ->keyBy('id');

            foreach ($normalizedAnswers as $symptomId => $option) {
                $symptom = $symptoms->get($symptomId);

                if ($symptom === null) {
                    throw ValidationException::withMessages([
                        'answers' => 'Gejala yang dipilih tidak lagi tersedia pada versi konsultasi ini.',
                    ]);
                }

                $lockedSession->answers()->create([
                    'symptom_id' => $symptom->id,
                    'label_snapshot' => $this->answerScaleLabel->display($option),
                    'cf_user' => $option->cf_user,
                    'question_snapshot' => $symptom->question,
                ]);
            }

            $rules = $version->knowledgeRules()
                ->where('is_active', true)
                ->whereIn('symptom_id', array_keys($normalizedAnswers))
                ->whereHas('damageHypothesis', fn ($query) => $query
                    ->where('is_active', true)
                    ->where('scope', 'hardware'))
                ->with(['symptom', 'damageHypothesis', 'knowledgeSource'])
                ->get()
                ->sortBy(fn ($rule): string => $rule->symptom->code.'|'.$rule->damageHypothesis->code)
                ->values();

            $contributionsByDamage = [];

            foreach ($rules as $rule) {
                $option = $normalizedAnswers[$rule->symptom_id] ?? null;

                if ($option === null || (float) $option->cf_user === 0.0) {
                    continue;
                }

                $contributionsByDamage[$rule->damage_hypothesis_id][] = [
                    'rule' => $rule,
                    'cf_user' => (float) $option->cf_user,
                    'cf_evidence' => $this->calculator->calculateEvidence(
                        (float) $option->cf_user,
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

                    $result->evidence()->create([
                        'symptom_id' => $rule->symptom_id,
                        'symptom_snapshot' => $rule->symptom->question,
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
                'submitted_at' => now(),
            ]);

            return $lockedSession->refresh();
        });
    }
}
