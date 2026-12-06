<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DamageHypothesis;
use App\Models\KnowledgeAuditLog;
use App\Models\KnowledgeBaseVersion;
use App\Models\KnowledgeRule;
use App\Models\KnowledgeSource;
use App\Models\Symptom;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\Contracts\View\View;

class KnowledgeRuleController extends Controller
{
    public function index(KnowledgeBaseVersion $version): View
    {
        abort_unless($version->status === 'draft', 404);

        $version->load([
            'knowledgeRules' => fn ($query) => $query
                ->with(['damageHypothesis', 'symptom', 'knowledgeSource'])
                ->orderBy('damage_hypothesis_id')
                ->orderBy('symptom_id'),
        ]);

        return view('admin.knowledge.rules', [
            'version' => $version,
            'damages' => DamageHypothesis::query()->where('is_active', true)->where('scope', 'hardware')->orderBy('code')->get(),
            'symptoms' => Symptom::query()->where('is_active', true)->orderBy('code')->get(),
            'sources' => KnowledgeSource::query()->orderBy('title')->get(),
        ]);
    }

    public function store(Request $request, KnowledgeBaseVersion $version): RedirectResponse
    {
        abort_unless($version->status === 'draft', 404);

        $validated = $request->validate([
            'damage_hypothesis_id' => ['required', 'integer', 'exists:damage_hypotheses,id'],
            'symptom_id' => ['required', 'integer', 'exists:symptoms,id'],
            'knowledge_source_id' => ['required', 'integer', 'exists:knowledge_sources,id'],
            'source_locator' => ['required', 'string', 'max:120'],
            'mb' => ['required', 'numeric', 'min:0', 'max:1'],
            'md' => ['required', 'numeric', 'min:0', 'max:1'],
        ]);

        DB::transaction(function () use ($request, $version, $validated): void {
            $lockedVersion = KnowledgeBaseVersion::query()->lockForUpdate()->findOrFail($version->id);
            abort_unless($lockedVersion->status === 'draft', 404);

            $damage = DamageHypothesis::query()
                ->whereKey($validated['damage_hypothesis_id'])
                ->where('is_active', true)
                ->where('scope', 'hardware')
                ->firstOrFail();
            $symptom = Symptom::query()
                ->whereKey($validated['symptom_id'])
                ->where('is_active', true)
                ->firstOrFail();
            $source = KnowledgeSource::query()->findOrFail($validated['knowledge_source_id']);

            $duplicate = $lockedVersion->knowledgeRules()
                ->where('damage_hypothesis_id', $damage->id)
                ->where('symptom_id', $symptom->id)
                ->exists();

            if ($duplicate) {
                throw ValidationException::withMessages([
                    'rule' => 'Pasangan hipotesis dan gejala sudah tercatat pada versi ini.',
                ]);
            }

            $mb = (float) $validated['mb'];
            $md = (float) $validated['md'];
            $rule = $lockedVersion->knowledgeRules()->create([
                'damage_hypothesis_id' => $damage->id,
                'symptom_id' => $symptom->id,
                'knowledge_source_id' => $source->id,
                'source_locator' => $validated['source_locator'] ?? null,
                'mb' => $mb,
                'md' => $md,
                'cf_expert' => $mb - $md,
                'is_active' => true,
            ]);

            KnowledgeAuditLog::query()->create([
                'actor_id' => $request->user()->id,
                'action' => 'knowledge_rule.created',
                'entity_type' => 'knowledge_rule',
                'entity_id' => $rule->id,
                'after_json' => [
                    'version' => $lockedVersion->version,
                    'damage_code' => $damage->code,
                    'symptom_code' => $symptom->code,
                    'mb' => $mb,
                    'md' => $md,
                    'cf_expert' => $mb - $md,
                    'source_id' => $source->id,
                ],
                'reason' => 'Admin menambahkan aturan dari sumber yang dipilih.',
            ]);
        });

        return back()->with('status', 'Aturan CF berhasil ditambahkan.');
    }

    public function update(Request $request, KnowledgeBaseVersion $version, KnowledgeRule $rule): RedirectResponse
    {
        abort_unless($version->status === 'draft' && $rule->knowledge_base_version_id === $version->id, 404);

        $validated = $request->validate([
            'damage_hypothesis_id' => ['required', 'integer', 'exists:damage_hypotheses,id'],
            'symptom_id' => ['required', 'integer', 'exists:symptoms,id'],
            'knowledge_source_id' => ['required', 'integer', 'exists:knowledge_sources,id'],
            'source_locator' => ['required', 'string', 'max:120'],
            'mb' => ['required', 'numeric', 'min:0', 'max:1'],
            'md' => ['required', 'numeric', 'min:0', 'max:1'],
        ]);

        DB::transaction(function () use ($request, $version, $rule, $validated): void {
            $lockedVersion = KnowledgeBaseVersion::query()->lockForUpdate()->findOrFail($version->id);
            abort_unless($lockedVersion->status === 'draft', 404);
            $lockedRule = $lockedVersion->knowledgeRules()->lockForUpdate()->findOrFail($rule->id);
            $damage = DamageHypothesis::query()
                ->whereKey($validated['damage_hypothesis_id'])
                ->where('is_active', true)
                ->where('scope', 'hardware')
                ->firstOrFail();
            $symptom = Symptom::query()->whereKey($validated['symptom_id'])->where('is_active', true)->firstOrFail();
            $source = KnowledgeSource::query()->findOrFail($validated['knowledge_source_id']);
            $duplicate = $lockedVersion->knowledgeRules()
                ->where('id', '!=', $lockedRule->id)
                ->where('damage_hypothesis_id', $damage->id)
                ->where('symptom_id', $symptom->id)
                ->exists();

            if ($duplicate) {
                throw ValidationException::withMessages([
                    'rule' => 'Pasangan hipotesis dan gejala sudah tercatat pada versi ini.',
                ]);
            }

            $before = $lockedRule->only(['damage_hypothesis_id', 'symptom_id', 'knowledge_source_id', 'source_locator', 'mb', 'md', 'cf_expert', 'is_active']);
            $mb = (float) $validated['mb'];
            $md = (float) $validated['md'];
            $lockedRule->update([
                'damage_hypothesis_id' => $damage->id,
                'symptom_id' => $symptom->id,
                'knowledge_source_id' => $source->id,
                'source_locator' => $validated['source_locator'] ?? null,
                'mb' => $mb,
                'md' => $md,
                'cf_expert' => $mb - $md,
                'is_active' => true,
            ]);

            KnowledgeAuditLog::query()->create([
                'actor_id' => $request->user()->id,
                'action' => 'knowledge_rule.updated',
                'entity_type' => 'knowledge_rule',
                'entity_id' => $lockedRule->id,
                'before_json' => $before,
                'after_json' => $lockedRule->only(['damage_hypothesis_id', 'symptom_id', 'knowledge_source_id', 'source_locator', 'mb', 'md', 'cf_expert', 'is_active']),
                'reason' => 'Admin memperbarui aturan pada draft.',
            ]);
        });

        return back()->with('status', 'Aturan CF berhasil diperbarui.');
    }

    public function destroy(Request $request, KnowledgeBaseVersion $version, KnowledgeRule $rule): RedirectResponse
    {
        abort_unless($version->status === 'draft' && $rule->knowledge_base_version_id === $version->id, 404);

        DB::transaction(function () use ($request, $version, $rule): void {
            $lockedVersion = KnowledgeBaseVersion::query()->lockForUpdate()->findOrFail($version->id);
            abort_unless($lockedVersion->status === 'draft', 404);
            $lockedRule = $lockedVersion->knowledgeRules()->lockForUpdate()->findOrFail($rule->id);

            KnowledgeAuditLog::query()->create([
                'actor_id' => $request->user()->id,
                'action' => 'knowledge_rule.deactivated',
                'entity_type' => 'knowledge_rule',
                'entity_id' => $lockedRule->id,
                'before_json' => $lockedRule->only(['damage_hypothesis_id', 'symptom_id', 'mb', 'md', 'cf_expert', 'is_active']),
                'after_json' => ['is_active' => false],
                'reason' => 'Admin menonaktifkan aturan pada draft.',
            ]);

            $lockedRule->update(['is_active' => false]);
        });

        return back()->with('status', 'Aturan dinonaktifkan pada draft.');
    }
}
