<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KnowledgeAuditLog;
use Illuminate\Http\Request;
use Illuminate\Contracts\View\View;

class KnowledgeAuditController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:120'],
            'action' => ['nullable', 'string', 'max:120'],
            'entity_type' => ['nullable', 'string', 'max:80'],
        ]);
        $search = trim($filters['q'] ?? '');
        $action = $filters['action'] ?? '';
        $entityType = $filters['entity_type'] ?? '';

        $logsQuery = KnowledgeAuditLog::query()
            ->with('actor')
            ->latest('created_at')
            ->orderByDesc('id');

        if ($search !== '') {
            $logsQuery->where(function ($query) use ($search): void {
                $query->where('action', 'like', "%{$search}%")
                    ->orWhere('entity_type', 'like', "%{$search}%")
                    ->orWhere('reason', 'like', "%{$search}%")
                    ->orWhereHas('actor', fn ($actorQuery) => $actorQuery
                        ->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%"));

                if (ctype_digit($search)) {
                    $query->orWhere('entity_id', (int) $search);
                }
            });
        }

        if ($action !== '') {
            $logsQuery->where('action', $action);
        }

        if ($entityType !== '') {
            $logsQuery->where('entity_type', $entityType);
        }

        return view('admin.audit.index', [
            'logs' => $logsQuery->paginate(30)->withQueryString(),
            'search' => $search,
            'actionFilter' => $action,
            'entityTypeFilter' => $entityType,
            'actions' => KnowledgeAuditLog::query()->select('action')->distinct()->orderBy('action')->pluck('action'),
            'entityTypes' => KnowledgeAuditLog::query()->select('entity_type')->distinct()->orderBy('entity_type')->pluck('entity_type'),
        ]);
    }
}
