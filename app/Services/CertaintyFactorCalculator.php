<?php

namespace App\Services;

use InvalidArgumentException;

/**
 * Pure, deterministic signed certainty-factor arithmetic.
 *
 * @phpstan-type CombineStep array{
 *     order: int,
 *     previous: float,
 *     contribution: float,
 *     formula: string,
 *     combined: float
 * }
 */
final class CertaintyFactorCalculator
{
    private const EPSILON = 1.0E-12;

    public function calculateEvidence(float $userCf, float $expertCf): float
    {
        $this->assertCf($userCf, 'CF_user');
        $this->assertCf($expertCf, 'CF_pakar');

        return $this->normalize($userCf * $expertCf);
    }

    /**
     * @param  list<float|int>  $contributions  Contributions must already be in stable order.
     * @return array{status: 'combined'|'conflict', cf: float|null, steps: list<array{order: int, previous: float, contribution: float, formula: string, combined: float|null}>}
     */
    public function combine(array $contributions): array
    {
        $combined = 0.0;
        $steps = [];

        foreach (array_values($contributions) as $index => $contribution) {
            if (! is_int($contribution) && ! is_float($contribution)) {
                throw new InvalidArgumentException('Setiap kontribusi CF harus berupa angka.');
            }

            $contribution = (float) $contribution;
            $this->assertCf($contribution, 'CF_evidence');

            $previous = $combined;
            $step = $this->combinePair($previous, $contribution);

            if ($step === null) {
                $steps[] = [
                    'order' => $index + 1,
                    'previous' => $previous,
                    'contribution' => $contribution,
                    'formula' => 'conflict',
                    'combined' => null,
                ];

                return [
                    'status' => 'conflict',
                    'cf' => null,
                    'steps' => $steps,
                ];
            }

            $combined = $step['value'];
            $steps[] = [
                'order' => $index + 1,
                'previous' => $previous,
                'contribution' => $contribution,
                'formula' => $step['formula'],
                'combined' => $combined,
            ];
        }

        return [
            'status' => 'combined',
            'cf' => $combined,
            'steps' => $steps,
        ];
    }

    /**
     * @return array{formula: string, value: float}|null Null means perfect opposite evidence.
     */
    private function combinePair(float $old, float $new): ?array
    {
        if ($old === 0.0) {
            return ['formula' => 'zero_identity', 'value' => $new];
        }

        if ($new === 0.0) {
            return ['formula' => 'zero_identity', 'value' => $old];
        }

        if ($old > 0.0 && $new > 0.0) {
            return [
                'formula' => 'positive: old + new * (1 - old)',
                'value' => $this->normalize($old + ($new * (1.0 - $old))),
            ];
        }

        if ($old < 0.0 && $new < 0.0) {
            return [
                'formula' => 'negative: old + new * (1 + old)',
                'value' => $this->normalize($old + ($new * (1.0 + $old))),
            ];
        }

        $denominator = 1.0 - min(abs($old), abs($new));

        if (abs($denominator) <= self::EPSILON) {
            return null;
        }

        return [
            'formula' => 'mixed: (old + new) / (1 - min(abs(old), abs(new)))',
            'value' => $this->normalize(($old + $new) / $denominator),
        ];
    }

    private function assertCf(float $value, string $field): void
    {
        if (! is_finite($value) || $value < -1.0 || $value > 1.0) {
            throw new InvalidArgumentException("{$field} harus berada pada rentang -1 sampai 1.");
        }
    }

    private function normalize(float $value): float
    {
        if ($value > 1.0 && $value <= 1.0 + self::EPSILON) {
            return 1.0;
        }

        if ($value < -1.0 && $value >= -1.0 - self::EPSILON) {
            return -1.0;
        }

        $this->assertCf($value, 'Hasil CF');

        return $value;
    }
}
