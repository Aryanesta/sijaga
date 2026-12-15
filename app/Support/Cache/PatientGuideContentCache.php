<?php

namespace App\Support\Cache;

use App\Enums\Surgicare\GuideType;

final class PatientGuideContentCache
{
    public static function forgetGuideType(GuideType $guideType): void
    {
        $value = $guideType->value;

        MasterContentCache::forget("surgicare:guide:{$value}:education_page");
        MasterContentCache::forget("surgicare:guide:{$value}:master_checklist_keys");
        MasterContentCache::forget("surgicare:guide:{$value}:all_checklist_keys");
    }
}
