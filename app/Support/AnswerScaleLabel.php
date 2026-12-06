<?php

namespace App\Support;

use App\Models\AnswerScaleOption;

final class AnswerScaleLabel
{
    public function display(AnswerScaleOption $option): string
    {
        if ($option->is_unknown) {
            return 'Saya belum tahu / tidak yakin';
        }

        return match (number_format((float) $option->cf_user, 1, '.', '')) {
            '-1.0' => 'Saya yakin gejala ini tidak terjadi',
            '-0.8' => 'Saya hampir yakin gejala ini tidak terjadi',
            '-0.6' => 'Kemungkinan besar gejala ini tidak terjadi',
            '-0.4' => 'Mungkin gejala ini tidak terjadi',
            '0.4' => 'Mungkin gejala ini terjadi',
            '0.6' => 'Kemungkinan besar gejala ini terjadi',
            '0.8' => 'Saya hampir yakin gejala ini terjadi',
            '1.0' => 'Saya yakin gejala ini terjadi',
            default => $option->label,
        };
    }
}
