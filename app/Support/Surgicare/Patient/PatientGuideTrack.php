<?php

namespace App\Support\Surgicare\Patient;

use App\Enums\Surgicare\GuideType;

enum PatientGuideTrack: string
{
    case PreOp = 'pre_op';
    case PostOp = 'post_op';
    case Family = 'family';

    public function label(): string
    {
        return match ($this) {
            self::PreOp => 'Sebelum Operasi',
            self::PostOp => 'Setelah Operasi',
            self::Family => 'Untuk Keluarga',
        };
    }

    public function guideType(): GuideType
    {
        return match ($this) {
            self::PreOp => GuideType::PreOp,
            self::PostOp => GuideType::PostOp,
            self::Family => GuideType::Family,
        };
    }
}
