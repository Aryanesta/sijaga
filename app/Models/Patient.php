<?php

namespace App\Models;

use App\Enums\Angsmart\SurgicalPhase;
use App\Enums\PatientAdmissionStatus;
use App\Enums\PatientCarePhase;
use App\Enums\PatientStatus;
use App\Enums\Surgicare\GuideType;
use App\Policies\PatientPolicy;
use App\Support\Ansafe\AnsafePatientPresenter;
use App\Support\Surgicare\Patient\PatientQuizRepository;
use Database\Factories\PatientFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[UsePolicy(PatientPolicy::class)]
#[Fillable([
    'slug',
    'medical_record_no',
    'name',
    'date_of_birth',
    'gender',
    'room_bed',
    'diagnosis',
    'procedure_type',
    'phase_status',
    'surgicare_portal_welcomed_at',
    'created_by',
    'status',
])]
final class Patient extends Model
{
    /** @use HasFactory<PatientFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
            'phase_status' => PatientCarePhase::class,
            'status' => PatientStatus::class,
            'surgicare_portal_welcomed_at' => 'datetime',
        ];
    }

    public function admissions(): HasMany
    {
        return $this->hasMany(PatientAdmission::class);
    }

    public function activeAdmission(): HasOne
    {
        return $this->hasOne(PatientAdmission::class)
            ->where('status', PatientAdmissionStatus::Active);
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function guideLogs(): HasMany
    {
        return $this->hasMany(PatientGuideLog::class);
    }

    public function familyQuestionNotes(): HasOne
    {
        return $this->hasOne(PatientFamilyQuestionNote::class);
    }

    public function quizAttempts(): HasMany
    {
        return $this->hasMany(PatientGuideQuizAttempt::class);
    }

    public function portalUser(): HasOne
    {
        return $this->hasOne(User::class);
    }

    public function nursingCares(): HasMany
    {
        return $this->hasMany(NursingCare::class);
    }

    public function shiftReports(): HasMany
    {
        return $this->hasMany(ShiftReport::class);
    }

    public function educationVideoEngagements(): HasMany
    {
        return $this->hasMany(EducationVideoEngagement::class);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * @return array{room: string, bed: string}
     */
    public function portalRoomBed(): array
    {
        $this->loadMissing('activeAdmission');

        $source = $this->activeAdmission?->room_bed ?? $this->room_bed ?? '';

        return AnsafePatientPresenter::parseRoomBed($source);
    }

    /**
     * @return array{
     *     slug: string,
     *     name: string,
     *     medical_record: string,
     *     procedure: string,
     *     diagnosis: string,
     *     age: int,
     *     room: string,
     *     bed: string,
     *     phase: SurgicalPhase,
     *     care_phase: string,
     *     care_phase_label: string
     * }
     */
    public function toPortalContext(): array
    {
        $roomBed = $this->portalRoomBed();

        return [
            'slug' => $this->slug,
            'name' => $this->name,
            'medical_record' => $this->medical_record_no,
            'procedure' => $this->procedure_type ?? '—',
            'diagnosis' => $this->diagnosis ?? '—',
            'age' => (int) $this->date_of_birth->age,
            'room' => $roomBed['room'],
            'bed' => $roomBed['bed'],
            'phase' => $this->surgicalPhase(),
            'care_phase' => $this->phase_status->value,
            'care_phase_label' => $this->phase_status->label(),
        ];
    }

    /**
     * surgicalPhase is a helper method to get the surgical phase of the patient.
     *
     *
     * @throws \Exception
     */
    public function surgicalPhase(): SurgicalPhase
    {
        return app(PatientQuizRepository::class)->resolveSurgicalPhase($this);
    }

    /**
     * guideLogFor is a helper method to get the guide log for a given guide type.
     *
     * @param  GuideType  $guideType  - The guide type to get the log for.
     *
     * @throws \Exception
     */
    public function guideLogFor(GuideType $guideType): PatientGuideLog
    {
        $admission = $this->activeAdmission;

        if ($admission === null) {
            $admission = $this->admissions()
                ->where('status', PatientAdmissionStatus::Active)
                ->first();
        }

        $attributes = ['guide_type' => $guideType->value];
        $values = ['checklist_status' => 'NOT_STARTED'];

        if ($admission !== null) {
            $attributes['patient_admission_id'] = $admission->id;
        }

        $log = $this->guideLogs()->firstOrCreate($attributes, $values);

        return $log;
    }
}
