<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KnowledgeAuditLog;
use App\Models\KnowledgeSource;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Contracts\View\View;

class KnowledgeSourceController extends Controller
{
    public function index(): View
    {
        return view('admin.sources.index', [
            'sources' => KnowledgeSource::query()->withCount('knowledgeRules')->orderBy('title')->paginate(20),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatedSource($request);
        DB::transaction(function () use ($request, $validated): void {
            $source = KnowledgeSource::query()->create($validated);

            KnowledgeAuditLog::query()->create([
                'actor_id' => $request->user()->id,
                'action' => 'knowledge_source.created',
                'entity_type' => 'knowledge_source',
                'entity_id' => $source->id,
                'after_json' => $source->only(['title', 'authors', 'publication', 'publication_year', 'identifier']),
                'reason' => 'Admin menambahkan provenance sumber.',
            ]);
        });

        return back()->with('status', 'Sumber pengetahuan berhasil ditambahkan.');
    }

    public function update(Request $request, KnowledgeSource $source): RedirectResponse
    {
        abort_if($source->knowledgeRules()
            ->whereHas('version', fn ($query) => $query->whereIn('status', ['published', 'retired']))
            ->exists(), 409, 'Sumber sudah dipakai knowledge base published/retired sehingga metadata provenance dikunci.');
        $validated = $this->validatedSource($request, $source);
        $before = $source->only(array_keys($validated));
        DB::transaction(function () use ($request, $source, $validated, $before): void {
            $source->update($validated);

            KnowledgeAuditLog::query()->create([
                'actor_id' => $request->user()->id,
                'action' => 'knowledge_source.updated',
                'entity_type' => 'knowledge_source',
                'entity_id' => $source->id,
                'before_json' => $before,
                'after_json' => $source->only(array_keys($validated)),
                'reason' => 'Admin memperbarui metadata sumber.',
            ]);
        });

        return back()->with('status', 'Metadata sumber berhasil diperbarui.');
    }

    /** @return array<string, mixed> */
    private function validatedSource(Request $request, ?KnowledgeSource $source = null): array
    {
        $identifierRule = Rule::unique('knowledge_sources', 'identifier');

        if ($source !== null) {
            $identifierRule->ignore($source->id);
        }

        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'authors' => ['nullable', 'string', 'max:2000'],
            'publication' => ['nullable', 'string', 'max:255'],
            'publication_year' => ['nullable', 'integer', 'between:1900,2100'],
            'source_table' => ['nullable', 'string', 'max:80'],
            'source_pages' => ['nullable', 'string', 'max:80'],
            'identifier' => ['nullable', 'string', 'max:255', $identifierRule],
            'url' => ['nullable', 'url', 'max:2000'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]);
    }
}
