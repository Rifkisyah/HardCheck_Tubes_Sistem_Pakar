<?php

namespace App\Http\Controllers;

use App\Models\DiagnosisSession;
use App\Models\Symptom;
use App\Services\ConsultationSymptomPresenter;
use App\Services\DiagnosisService;
use App\Support\AnswerScaleLabel;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;

class ConsultationController extends Controller
{
    public function start(Request $request, DiagnosisService $diagnosisService): RedirectResponse
    {
        $session = $diagnosisService->start($request->user());

        return redirect()->route('consultations.show', $session);
    }

    public function show(
        DiagnosisSession $session,
        ConsultationSymptomPresenter $symptomPresenter,
        AnswerScaleLabel $answerScaleLabel,
    ): View|RedirectResponse
    {
        Gate::authorize('view', $session);

        if ($session->status !== 'in_progress') {
            return redirect()->route('consultations.result', $session);
        }

        $session->load('version');
        $symptoms = Symptom::query()
            ->where('is_active', true)
            ->whereHas('knowledgeRules', fn ($query) => $query
                ->where('knowledge_base_version_id', $session->knowledge_base_version_id)
                ->where('is_active', true)
                ->whereHas('damageHypothesis', fn ($damageQuery) => $damageQuery
                    ->where('is_active', true)
                    ->where('scope', 'hardware')))
            ->orderBy('code')
            ->get();

        return view('consultations.show', [
            'session' => $session,
            'symptoms' => $symptoms,
            'symptomPresenter' => $symptomPresenter,
            'answerScaleOptions' => $session->version->answerScaleOptions()
                ->where('cf_user', '>', 0)
                ->orderBy('sort_order')
                ->get(),
            'answerScaleLabel' => $answerScaleLabel,
        ]);
    }

    public function submit(Request $request, DiagnosisSession $session, DiagnosisService $diagnosisService): RedirectResponse
    {
        Gate::authorize('update', $session);

        $validated = $request->validate([
            'selected_symptoms' => ['nullable', 'array', 'max:100'],
            'selected_symptoms.*' => ['required', 'integer', 'distinct'],
            'answers' => ['nullable', 'array', 'max:100'],
            'answers.*' => ['required', 'integer'],
            'reviewed' => ['accepted'],
        ]);

        $diagnosisService->submit(
            $session,
            $request->user(),
            $validated['selected_symptoms'] ?? [],
            $validated['answers'] ?? [],
        );

        return redirect()->route('consultations.result', $session);
    }

    public function result(Request $request, DiagnosisSession $session): View
    {
        Gate::authorize('view', $session);

        abort_unless($session->status === 'completed', 404);

        $session->load([
            'version',
            'answers' => fn ($query) => $query->orderBy('id'),
            'results' => fn ($query) => $query->orderByRaw('CASE WHEN `rank` IS NULL THEN 1 ELSE 0 END')->orderBy('rank')->orderBy('damage_snapshot'),
            'results.solutionSnapshots',
        ]);

        return view('consultations.result', ['session' => $session]);
    }
}
