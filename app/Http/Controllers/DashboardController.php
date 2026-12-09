<?php

namespace App\Http\Controllers;

use App\Models\DiagnosisSession;
use App\Models\DamageSymptomRule;
use App\Models\DamageHypothesis;
use App\Models\HardwareComponent;
use App\Models\Symptom;
use App\Models\User;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function user(): View
    {
        $sessions = request()->user()
            ->diagnosisSessions()
            ->latest('started_at')
            ->limit(5)
            ->get();

        return view('dashboard', [
            'sessions' => $sessions,
            'canConsult' => DamageSymptomRule::query()
                ->where('is_active', true)
                ->whereHas('symptom', fn ($query) => $query->where('is_active', true))
                ->whereHas('damageHypothesis', fn ($query) => $query
                    ->where('is_active', true)
                    ->whereHas('hardwareComponent', fn ($componentQuery) => $componentQuery->where('is_active', true)))
                ->exists(),
        ]);
    }

    public function admin(): View
    {
        return view('admin.dashboard', [
            'userCount' => User::query()->where('role', 'user')->count(),
            'sessionCount' => DiagnosisSession::query()->count(),
            'componentCount' => HardwareComponent::query()->where('is_active', true)->count(),
            'damageCount' => DamageHypothesis::query()->where('is_active', true)->count(),
            'symptomCount' => Symptom::query()->where('is_active', true)->count(),
            'ruleCount' => DamageSymptomRule::query()->where('is_active', true)->count(),
        ]);
    }
}
