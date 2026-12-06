<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KnowledgeBaseVersion;
use App\Services\KnowledgeBasePublisher;
use App\Services\KnowledgeBaseValidator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Contracts\View\View;

class KnowledgeBaseController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:120'],
            'status' => ['nullable', 'in:draft,published,retired'],
        ]);
        $search = trim($filters['q'] ?? '');
        $status = $filters['status'] ?? '';

        $versionsQuery = KnowledgeBaseVersion::query()
            ->with('creator')
            ->withCount(['knowledgeRules', 'answerScaleOptions'])
            ->latest()
            ->orderByDesc('id');

        if ($search !== '') {
            $versionsQuery->where(function ($query) use ($search): void {
                $query->where('version', 'like', "%{$search}%")
                    ->orWhere('notes', 'like', "%{$search}%")
                    ->orWhereHas('creator', fn ($creatorQuery) => $creatorQuery
                        ->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%"));
            });
        }

        if ($status !== '') {
            $versionsQuery->where('status', $status);
        }

        $versions = $versionsQuery->paginate(15)->withQueryString();

        $sourceVersions = KnowledgeBaseVersion::query()
            ->whereIn('status', ['draft', 'published'])
            ->latest()
            ->get(['id', 'version', 'status']);

        return view('admin.knowledge.index', [
            'versions' => $versions,
            'sourceVersions' => $sourceVersions,
            'search' => $search,
            'statusFilter' => $status,
        ]);
    }

    public function store(Request $request, KnowledgeBasePublisher $publisher): RedirectResponse
    {
        $validated = $request->validate([
            'notes' => ['nullable', 'string', 'max:2000'],
            'source_version_id' => ['nullable', 'integer', 'exists:knowledge_base_versions,id'],
        ]);

        $sourceVersion = isset($validated['source_version_id'])
            ? KnowledgeBaseVersion::query()->findOrFail($validated['source_version_id'])
            : null;

        $version = $publisher->createDraft($request->user(), $validated['notes'] ?? null, $sourceVersion);

        $message = "Draft {$version->version} berhasil dibuat.";

        if ($sourceVersion !== null) {
            $message .= " Aturan dan skala disalin dari {$sourceVersion->version}; perubahan pada draft ini tidak mengubah versi sumber.";
        } else {
            $message .= ' Skala sembilan jawaban default disiapkan.';
        }

        return redirect()->route('admin.knowledge.index')->with('status', $message);
    }

    public function review(KnowledgeBaseVersion $version, KnowledgeBaseValidator $validator): View|RedirectResponse
    {
        if ($version->status !== 'draft') {
            return redirect()->route('admin.knowledge.index')->with(
                'status',
                "Versi {$version->version} berstatus {$version->status}. Halaman review hanya tersedia untuk versi draft; pilih draft dari daftar.",
            );
        }

        $version->load('creator');

        $summary = [
            'rules' => $version->knowledgeRules()->count(),
            'active_rules' => $version->knowledgeRules()->where('is_active', true)->count(),
            'inactive_rules' => $version->knowledgeRules()->where('is_active', false)->count(),
            'active_rule_sources' => $version->knowledgeRules()
                ->where('is_active', true)
                ->distinct()
                ->count('knowledge_source_id'),
            'answer_options' => $version->answerScaleOptions()->count(),
            'unknown_options' => $version->answerScaleOptions()->where('is_unknown', true)->count(),
            'active_solutions' => $version->solutions()->where('is_active', true)->count(),
        ];

        return view('admin.knowledge.review', [
            'version' => $version,
            'issues' => $validator->issues($version),
            'summary' => $summary,
        ]);
    }

    public function publish(
        Request $request,
        KnowledgeBaseVersion $version,
        KnowledgeBasePublisher $publisher,
    ): RedirectResponse {
        $publisher->publish($version, $request->user());

        return back()->with('status', "Versi {$version->version} berhasil diterbitkan.");
    }
}
