<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Contracts\View\View;

class DiagnosisHistoryController extends Controller
{
    public function index(Request $request): View
    {
        $statusFilter = $request->query('status');

        $sessionsQuery = $request->user()->diagnosisSessions()
            ->with('version')
            ->withCount([
                'answers',
                'results as positive_results_count' => fn ($query) => $query->where('result_status', 'positive'),
            ])
            ->latest('started_at');

        if (in_array($statusFilter, ['in_progress', 'completed'], true)) {
            $sessionsQuery->where('status', $statusFilter);
        } else {
            $statusFilter = '';
        }

        $sessions = $sessionsQuery->paginate(15)->withQueryString();

        return view('consultations.history', [
            'sessions' => $sessions,
            'statusFilter' => $statusFilter,
        ]);
    }
}
