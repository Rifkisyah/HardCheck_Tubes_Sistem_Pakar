<?php

namespace App\Http\Controllers;

use App\Models\DiagnosisSession;
use App\Models\KnowledgeBaseVersion;
use App\Models\User;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function user(): View
    {
        $sessions = request()->user()
            ->diagnosisSessions()
            ->with('version')
            ->latest('started_at')
            ->limit(5)
            ->get();

        $activeVersion = KnowledgeBaseVersion::query()
            ->where('status', 'published')
            ->latest('published_at')
            ->first(['id', 'version']);

        return view('dashboard', [
            'sessions' => $sessions,
            'activeVersion' => $activeVersion,
        ]);
    }

    public function admin(): View
    {
        $draftVersion = KnowledgeBaseVersion::query()
            ->where('status', 'draft')
            ->withCount(['knowledgeRules', 'answerScaleOptions'])
            ->latest()
            ->first();

        return view('admin.dashboard', [
            'userCount' => User::query()->where('role', 'user')->count(),
            'sessionCount' => DiagnosisSession::query()->count(),
            'activeVersion' => KnowledgeBaseVersion::query()->where('status', 'published')->latest('published_at')->first(),
            'draftVersion' => $draftVersion,
        ]);
    }
}
