<?php

namespace App\Support\Audit;

use App\Models\User;
use Illuminate\Support\Facades\DB;

final class AuditLogger
{
    /**
     * @param  array<string, mixed>|null  $detail
     */
    public static function log(
        User $user,
        string $action,
        string $entityName,
        int $entityId,
        ?int $patientId = null,
        ?array $detail = null,
    ): void {
        DB::table('audit_logs')->insert([
            'user_id' => $user->id,
            'patient_id' => $patientId,
            'action' => $action,
            'entity_name' => $entityName,
            'entity_id' => $entityId,
            'detail' => $detail !== null ? json_encode($detail) : null,
            'ip_address' => request()->ip() ?? '0.0.0.0',
            'recorded_at' => now(),
        ]);
    }
}
