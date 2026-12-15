<?php

namespace App\Actions\Integration\Nurse;

use App\Exceptions\Integration\StaffNurseCannotBeDeletedException;
use App\Models\NursingCare;
use App\Models\Patient;
use App\Models\ShiftReport;
use App\Models\User;
use Illuminate\Support\Facades\DB;

final class DeleteNurseStaffUserAction
{
    /**
     * @throws StaffNurseCannotBeDeletedException
     */
    public function handle(User $staffUser): void
    {
        if ($this->hasBlockingReferences($staffUser->id)) {
            throw new StaffNurseCannotBeDeletedException;
        }

        $staffUser->delete();
    }

    private function hasBlockingReferences(int $userId): bool
    {
        if (Patient::query()->where('created_by', $userId)->exists()) {
            return true;
        }

        if (NursingCare::query()->where('nurse_id', $userId)->exists()) {
            return true;
        }

        if (ShiftReport::query()->where('nurse_id', $userId)->exists()) {
            return true;
        }

        if (DB::table('preop_verifications')->where('nurse_id', $userId)->exists()) {
            return true;
        }

        if (DB::table('postop_verifications')->where('nurse_id', $userId)->exists()) {
            return true;
        }

        if (DB::table('family_members')->where('registered_by', $userId)->exists()) {
            return true;
        }

        return false;
    }
}
