<?php

namespace App\Services;

use App\Models\KnowledgeAuditLog;
use App\Models\KnowledgeBaseVersion;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class KnowledgeBasePublisher
{
    /** @var array<string, float> */
    private const ANSWER_SCALE = [
        'Pasti Tidak' => -1.0,
        'Hampir Pasti Tidak' => -0.8,
        'Kemungkinan Besar Tidak' => -0.6,
        'Mungkin Tidak' => -0.4,
        'Tidak Tahu / Tidak Yakin' => 0.0,
        'Mungkin' => 0.4,
        'Kemungkinan Besar' => 0.6,
        'Hampir Pasti' => 0.8,
        'Pasti' => 1.0,
    ];

    public function __construct(private readonly KnowledgeBaseValidator $validator)
    {
    }

    public function createDraft(
        User $actor,
        ?string $notes = null,
        ?KnowledgeBaseVersion $sourceVersion = null,
    ): KnowledgeBaseVersion
    {
        return DB::transaction(function () use ($actor, $notes, $sourceVersion): KnowledgeBaseVersion {
            if ($sourceVersion !== null) {
                $sourceVersion = KnowledgeBaseVersion::query()
                    ->lockForUpdate()
                    ->findOrFail($sourceVersion->id);

                if (! in_array($sourceVersion->status, ['draft', 'published'], true)) {
                    throw ValidationException::withMessages([
                        'source_version_id' => 'Draft hanya dapat disalin dari versi draft atau published.',
                    ]);
                }

                $sourceVersion->load(['answerScaleOptions', 'knowledgeRules']);
            }

            $version = KnowledgeBaseVersion::query()->create([
                'version' => 'cf-'.now()->format('Ymd-His').'-'.Str::lower(Str::random(4)),
                'status' => 'draft',
                'created_by' => $actor->id,
                'notes' => $notes,
            ]);

            if ($sourceVersion === null) {
                $sortOrder = 1;

                foreach (self::ANSWER_SCALE as $label => $cfUser) {
                    $version->answerScaleOptions()->create([
                        'label' => $label,
                        'cf_user' => $cfUser,
                        'sort_order' => $sortOrder++,
                        'is_unknown' => $label === 'Tidak Tahu / Tidak Yakin',
                    ]);
                }
            } else {
                foreach ($sourceVersion->answerScaleOptions as $option) {
                    $version->answerScaleOptions()->create($option->only([
                        'label',
                        'cf_user',
                        'sort_order',
                        'is_unknown',
                    ]));
                }

                foreach ($sourceVersion->knowledgeRules as $rule) {
                    $version->knowledgeRules()->create($rule->only([
                        'damage_hypothesis_id',
                        'symptom_id',
                        'knowledge_source_id',
                        'source_locator',
                        'mb',
                        'md',
                        'cf_expert',
                        'is_active',
                    ]));
                }
            }

            $auditAfter = [
                'version' => $version->version,
                'status' => $version->status,
                'source_version' => $sourceVersion?->version,
                'copied_rule_count' => $sourceVersion?->knowledgeRules->count() ?? 0,
                'copied_scale_count' => $sourceVersion?->answerScaleOptions->count() ?? count(self::ANSWER_SCALE),
            ];

            KnowledgeAuditLog::query()->create([
                'actor_id' => $actor->id,
                'action' => 'knowledge_version.created',
                'entity_type' => 'knowledge_base_version',
                'entity_id' => $version->id,
                'after_json' => $auditAfter,
                'reason' => $sourceVersion === null
                    ? 'Membuat draft basis pengetahuan dengan skala default.'
                    : 'Membuat draft dengan menyalin aturan dan skala dari versi sumber.',
            ]);

            return $version;
        });
    }

    public function publish(KnowledgeBaseVersion $version, User $actor): KnowledgeBaseVersion
    {
        return DB::transaction(function () use ($version, $actor): KnowledgeBaseVersion {
            $lockedVersion = KnowledgeBaseVersion::query()->lockForUpdate()->findOrFail($version->id);

            if ($lockedVersion->status !== 'draft') {
                throw ValidationException::withMessages([
                    'knowledge_base' => 'Hanya versi draft yang dapat diterbitkan.',
                ]);
            }

            $issues = $this->validator->issues($lockedVersion);

            if ($issues !== []) {
                throw ValidationException::withMessages(['knowledge_base' => $issues]);
            }

            $previousVersions = KnowledgeBaseVersion::query()
                ->where('status', 'published')
                ->lockForUpdate()
                ->get();

            foreach ($previousVersions as $previousVersion) {
                KnowledgeAuditLog::query()->create([
                    'actor_id' => $actor->id,
                    'action' => 'knowledge_version.retired',
                    'entity_type' => 'knowledge_base_version',
                    'entity_id' => $previousVersion->id,
                    'before_json' => ['status' => 'published'],
                    'after_json' => ['status' => 'retired'],
                    'reason' => 'Versi sebelumnya digantikan oleh versi baru yang diterbitkan.',
                ]);
                $previousVersion->update(['status' => 'retired']);
            }

            $before = ['status' => $lockedVersion->status];
            $lockedVersion->update([
                'status' => 'published',
                'published_by' => $actor->id,
                'published_at' => now(),
            ]);

            KnowledgeAuditLog::query()->create([
                'actor_id' => $actor->id,
                'action' => 'knowledge_version.published',
                'entity_type' => 'knowledge_base_version',
                'entity_id' => $lockedVersion->id,
                'before_json' => $before,
                'after_json' => ['status' => 'published', 'published_at' => $lockedVersion->published_at?->toISOString()],
                'reason' => 'Menerbitkan versi setelah seluruh validasi lolos.',
            ]);

            return $lockedVersion->refresh();
        });
    }
}
