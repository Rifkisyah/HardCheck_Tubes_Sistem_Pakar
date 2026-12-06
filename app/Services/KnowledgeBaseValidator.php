<?php

namespace App\Services;

use App\Models\KnowledgeBaseVersion;

class KnowledgeBaseValidator
{
    /** @var array<string, float> */
    private const REQUIRED_SCALE = [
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

    /** @return list<string> */
    public function issues(KnowledgeBaseVersion $version): array
    {
        $issues = [];
        $rules = $version->knowledgeRules()
            ->with(['symptom', 'damageHypothesis.hardwareComponent', 'knowledgeSource'])
            ->where('is_active', true)
            ->get();

        if ($rules->isEmpty()) {
            $issues[] = 'Versi belum memiliki aturan CF aktif.';
        }

        foreach ($rules as $rule) {
            $mb = (float) $rule->mb;
            $md = (float) $rule->md;
            $expertCf = (float) $rule->cf_expert;

            if ($mb < 0.0 || $mb > 1.0 || $md < 0.0 || $md > 1.0) {
                $issues[] = "{$rule->damageHypothesis?->code}/{$rule->symptom?->code}: MB dan MD wajib berada pada 0–1.";
            }

            if (abs(($mb - $md) - $expertCf) > 0.00001) {
                $issues[] = "{$rule->damageHypothesis?->code}/{$rule->symptom?->code}: CF pakar tidak sama dengan MB − MD.";
            }

            if ($rule->knowledgeSource === null) {
                $issues[] = "{$rule->damageHypothesis?->code}/{$rule->symptom?->code}: sumber aturan belum tersedia.";
            }

            if (trim((string) $rule->source_locator) === '') {
                $issues[] = "Aturan {$rule->id}: lokasi tabel/halaman sumber wajib dicatat.";
            }

            if ($rule->symptom === null || ! $rule->symptom->is_active) {
                $issues[] = "Aturan {$rule->id}: gejala tidak ditemukan atau tidak aktif.";
            }

            if ($rule->damageHypothesis === null
                || ! $rule->damageHypothesis->is_active
                || $rule->damageHypothesis->scope !== 'hardware') {
                $issues[] = "Aturan {$rule->id}: hipotesis harus aktif dan berada dalam cakupan hardware.";
            }

            if ($rule->damageHypothesis?->hardwareComponent === null
                || ! $rule->damageHypothesis->hardwareComponent->is_active) {
                $issues[] = "Aturan {$rule->id}: komponen hardware tidak ditemukan atau tidak aktif.";
            }
        }

        $scale = $version->answerScaleOptions()->orderBy('sort_order')->get();

        if ($scale->count() !== count(self::REQUIRED_SCALE)) {
            $issues[] = 'Skala jawaban harus berisi sembilan pilihan.';
        }

        foreach (self::REQUIRED_SCALE as $label => $expectedValue) {
            $option = $scale->firstWhere('label', $label);

            if ($option === null || abs((float) $option->cf_user - $expectedValue) > 0.00001) {
                $issues[] = "Skala jawaban '{$label}' hilang atau nilainya tidak sesuai.";
            }
        }

        $unknownOption = $scale->firstWhere('is_unknown', true);

        if ($scale->where('is_unknown', true)->count() !== 1
            || abs((float) $unknownOption?->cf_user) > 0.00001) {
            $issues[] = 'Tepat satu pilihan Tidak Tahu harus ditandai unknown dan bernilai 0.';
        }

        $unsafeSolutions = $version->solutions()
            ->where('is_active', true)
            ->where(function ($query): void {
                $query->where('review_status', '!=', 'approved')
                    ->orWhere('safety_level', '!=', 'safe')
                    ->orWhere('instructions', 'like', '%jumper%');
            })
            ->exists();

        if ($unsafeSolutions) {
            $issues[] = 'Nonaktifkan atau tinjau semua solusi aktif yang belum approved; instruksi jumper tidak boleh diterbitkan.';
        }

        return array_values(array_unique($issues));
    }
}
