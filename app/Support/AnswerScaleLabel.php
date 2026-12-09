<?php

namespace App\Support;

final class AnswerScaleLabel
{
    /** @var list<array{value: string, label: string}> */
    private const OPTIONS = [
        ['value' => '0.4', 'label' => 'Mungkin gejala ini terjadi'],
        ['value' => '0.6', 'label' => 'Kemungkinan besar gejala ini terjadi'],
        ['value' => '0.8', 'label' => 'Saya hampir yakin gejala ini terjadi'],
        ['value' => '1.0', 'label' => 'Saya yakin gejala ini terjadi'],
    ];

    /** @return list<array{value: string, label: string}> */
    public function options(): array
    {
        return self::OPTIONS;
    }

    public function value(string $value): ?float
    {
        foreach (self::OPTIONS as $option) {
            if ($option['value'] === $value) {
                return (float) $option['value'];
            }
        }

        return null;
    }

    public function display(string $value): string
    {
        foreach (self::OPTIONS as $option) {
            if ($option['value'] === $value) {
                return $option['label'];
            }
        }

        return 'Tingkat pengalaman tidak valid';
    }
}
