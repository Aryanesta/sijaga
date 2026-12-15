<?php

use App\Http\Controllers\Angsmart\DashboardController as AngsmartDashboardController;
use App\Http\Controllers\Angsmart\DestroyNursingCareController as AngsmartDestroyNursingCareController;
use App\Http\Controllers\Angsmart\HandoverController as AngsmartHandoverController;
use App\Http\Controllers\Angsmart\ListPatientsDataController as AngsmartListPatientsDataController;
use App\Http\Controllers\Angsmart\NursingCareController as AngsmartNursingCareController;
use App\Http\Controllers\Angsmart\PatientListController as AngsmartPatientListController;
use App\Http\Controllers\Angsmart\ReportController as AngsmartReportController;
use App\Http\Controllers\Angsmart\StoreNursingCareController as AngsmartStoreNursingCareController;
use App\Http\Controllers\Angsmart\StoreShiftReportController as AngsmartStoreShiftReportController;
use App\Http\Controllers\Angsmart\UpdateNursingCareController as AngsmartUpdateNursingCareController;
use App\Http\Controllers\Ansafe\DashboardController as AnsafeDashboardController;
use App\Http\Controllers\Ansafe\EducationController as AnsafeEducationController;
use App\Http\Controllers\Ansafe\EducationCreateController as AnsafeEducationCreateController;
use App\Http\Controllers\Ansafe\EducationDestroyController as AnsafeEducationDestroyController;
use App\Http\Controllers\Ansafe\EducationPublishController as AnsafeEducationPublishController;
use App\Http\Controllers\Ansafe\EducationShowController as AnsafeEducationShowController;
use App\Http\Controllers\Ansafe\EducationStoreController as AnsafeEducationStoreController;
use App\Http\Controllers\Ansafe\EducationUnpublishController as AnsafeEducationUnpublishController;
use App\Http\Controllers\Ansafe\EducationUpdateController as AnsafeEducationUpdateController;
use App\Http\Controllers\Ansafe\FamilyMonitoringContentController as AnsafeFamilyMonitoringContentController;
use App\Http\Controllers\Ansafe\FamilyMonitoringController as AnsafeFamilyMonitoringController;
use App\Http\Controllers\Ansafe\ListPatientsDataController as AnsafeListPatientsDataController;
use App\Http\Controllers\Ansafe\Patient\PatientFamilyMonitoringController as AnsafePatientFamilyMonitoringController;
use App\Http\Controllers\Ansafe\Patient\PatientPortalController as AnsafePatientPortalController;
use App\Http\Controllers\Ansafe\Patient\StorePatientEngagementController as AnsafeStorePatientEngagementController;
use App\Http\Controllers\Ansafe\Patient\StorePatientFamilyMonitoringChecklistController as AnsafeStorePatientFamilyMonitoringChecklistController;
use App\Http\Controllers\Ansafe\PatientListController as AnsafePatientListController;
use App\Http\Controllers\Ansafe\PatientLookupController as AnsafePatientLookupController;
use App\Http\Controllers\Ansafe\ResetFamilyMonitoringContentController as AnsafeResetFamilyMonitoringContentController;
use App\Http\Controllers\Ansafe\SaveFamilyMonitoringContentController as AnsafeSaveFamilyMonitoringContentController;
use App\Http\Controllers\AppLauncherController;
use App\Http\Controllers\Integration\Nurse\DestroyNurseUserController;
use App\Http\Controllers\Integration\Nurse\ForceNursePasswordResetController;
use App\Http\Controllers\Integration\Nurse\ListNursePasswordAttentionController;
use App\Http\Controllers\Integration\Nurse\ListNurseUsersController;
use App\Http\Controllers\Integration\Nurse\NursePasswordAttentionCountController;
use App\Http\Controllers\Integration\Nurse\NursePasswordAttentionPageController;
use App\Http\Controllers\Integration\Nurse\ResolveNursePortalPasswordTicketController;
use App\Http\Controllers\Integration\Nurse\ShowNursePasswordCredentialController;
use App\Http\Controllers\Integration\Nurse\StoreNurseUserController;
use App\Http\Controllers\Integration\Nurse\UpdateNurseUserController;
use App\Http\Controllers\Integration\NurseManagementController;
use App\Http\Controllers\Integration\Patient\AdmissionHistoryPageController;
use App\Http\Controllers\Integration\Patient\DischargePatientController;
use App\Http\Controllers\Integration\Patient\ForcePatientPortalPasswordResetController;
use App\Http\Controllers\Integration\Patient\ListActivePatientsController;
use App\Http\Controllers\Integration\Patient\ListAdmissionHistoryController;
use App\Http\Controllers\Integration\Patient\ListPatientAdmissionsController;
use App\Http\Controllers\Integration\Patient\ListPatientPasswordAttentionController;
use App\Http\Controllers\Integration\Patient\ListReadmissionCandidatesController;
use App\Http\Controllers\Integration\Patient\PatientPasswordAttentionCountController;
use App\Http\Controllers\Integration\Patient\PatientPasswordAttentionPageController;
use App\Http\Controllers\Integration\Patient\ReadmitPatientController;
use App\Http\Controllers\Integration\Patient\ResolvePatientPortalPasswordTicketController;
use App\Http\Controllers\Integration\Patient\ShowPatientPasswordCredentialController;
use App\Http\Controllers\Integration\Patient\StorePatientController as IntegrationStorePatientController;
use App\Http\Controllers\Integration\Patient\UpdatePatientController;
use App\Http\Controllers\Integration\PatientManagementController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Surgicare\DashboardController as SurgicareDashboardController;
use App\Http\Controllers\Surgicare\DashboardIncompletePatientsDataController as SurgicareDashboardIncompletePatientsDataController;
use App\Http\Controllers\Surgicare\DismissPatientPortalWelcomeController;
use App\Http\Controllers\Surgicare\ListPatientsDataController as SurgicareListPatientsDataController;
use App\Http\Controllers\Surgicare\PatientAccountMonitoringController;
use App\Http\Controllers\Surgicare\PatientFamilyGuideController;
use App\Http\Controllers\Surgicare\PatientGuideContentController;
use App\Http\Controllers\Surgicare\PatientGuideQuizController;
use App\Http\Controllers\Surgicare\PatientListController as SurgicarePatientListController;
use App\Http\Controllers\Surgicare\PatientPortalDashboardController;
use App\Http\Controllers\Surgicare\PatientPostOpGuideController;
use App\Http\Controllers\Surgicare\PatientPreOpGuideController;
use App\Http\Controllers\Surgicare\PatientUnderstandingCheckController;
use App\Http\Controllers\Surgicare\ResetPatientGuideContentController;
use App\Http\Controllers\Surgicare\ResetPatientGuideQuizController;
use App\Http\Controllers\Surgicare\SavePatientFamilyQuestionNotesController;
use App\Http\Controllers\Surgicare\SavePatientGuideChecklistController;
use App\Http\Controllers\Surgicare\SavePatientGuideContentController;
use App\Http\Controllers\Surgicare\SavePatientGuideQuizController;
use App\Http\Controllers\Surgicare\SubmitPatientGuideChecklistController;
use App\Http\Controllers\Surgicare\SubmitPatientUnderstandingCheckController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [AppLauncherController::class, 'index'])
    ->middleware(['auth', 'verified', 'portal.password.current'])
    ->name('dashboard');

Route::middleware(['auth', 'verified', 'role:nurse,doctor,superadmin,admin'])
    ->prefix('integration/patients')
    ->name('integration.patients.')
    ->group(function (): void {
        Route::get('/', PatientManagementController::class)->name('index');
        Route::get('/history', AdmissionHistoryPageController::class)->name('history.index');
        Route::get('/data/active', ListActivePatientsController::class)->name('data.active');
        Route::get('/data/history', ListAdmissionHistoryController::class)->name('data.history');
        Route::get('/data/readmission-candidates', ListReadmissionCandidatesController::class)->name('data.readmission-candidates');
        Route::get('/password-attention', PatientPasswordAttentionPageController::class)->name('password-attention.index');
        Route::get('/data/password-attention', ListPatientPasswordAttentionController::class)->name('data.password-attention');
        Route::get('/data/password-attention/count', PatientPasswordAttentionCountController::class)->name('data.password-attention.count');
        Route::post('/', IntegrationStorePatientController::class)->name('store');
        Route::put('/{patient}', UpdatePatientController::class)
            ->where('patient', '[A-Za-z0-9-]+')
            ->name('update');
        Route::post('/{patient}/discharge', DischargePatientController::class)
            ->where('patient', '[A-Za-z0-9-]+')
            ->name('discharge');
        Route::post('/{patient}/readmit', ReadmitPatientController::class)
            ->where('patient', '[A-Za-z0-9-]+')
            ->name('readmit');
        Route::get('/{patient}/admissions', ListPatientAdmissionsController::class)
            ->where('patient', '[A-Za-z0-9-]+')
            ->name('admissions.index');
        Route::get('/{patient}/portal-user/password-credential', ShowPatientPasswordCredentialController::class)
            ->where('patient', '[A-Za-z0-9-]+')
            ->name('portal-user.password-credential.show');
        Route::post('/{patient}/portal-user/force-password-reset', ForcePatientPortalPasswordResetController::class)
            ->where('patient', '[A-Za-z0-9-]+')
            ->name('portal-user.force-password-reset');
        Route::post('/{patient}/portal-user/password-tickets/{ticket}/resolve', ResolvePatientPortalPasswordTicketController::class)
            ->where('patient', '[A-Za-z0-9-]+')
            ->whereNumber('ticket')
            ->name('portal-user.password-tickets.resolve');
    });

Route::middleware(['auth', 'verified', 'role:superadmin'])
    ->prefix('integration/nurses')
    ->name('integration.nurses.')
    ->group(function (): void {
        Route::get('/', NurseManagementController::class)->name('index');
        Route::get('/data', ListNurseUsersController::class)->name('data.index');
        Route::get('/password-attention', NursePasswordAttentionPageController::class)->name('password-attention.index');
        Route::get('/data/password-attention', ListNursePasswordAttentionController::class)->name('data.password-attention');
        Route::get('/data/password-attention/count', NursePasswordAttentionCountController::class)->name('data.password-attention.count');
        Route::post('/', StoreNurseUserController::class)->name('store');
        Route::put('/{user}', UpdateNurseUserController::class)
            ->whereNumber('user')
            ->name('update');
        Route::delete('/{user}', DestroyNurseUserController::class)
            ->whereNumber('user')
            ->name('destroy');
        Route::get('/{user}/password-credential', ShowNursePasswordCredentialController::class)
            ->whereNumber('user')
            ->name('password-credential.show');
        Route::post('/{user}/force-password-reset', ForceNursePasswordResetController::class)
            ->whereNumber('user')
            ->name('force-password-reset');
        Route::post('/{user}/password-tickets/{ticket}/resolve', ResolveNursePortalPasswordTicketController::class)
            ->whereNumber('user')
            ->whereNumber('ticket')
            ->name('password-tickets.resolve');
    });

Route::get('/apps/surgicon/{any?}', function (?string $any = null) {
    $suffix = $any !== null && $any !== '' ? '/'.$any : '';

    return redirect('/apps/surgicare'.$suffix, 301);
})->where('any', '.*');

Route::middleware(['auth', 'verified', 'portal.password.current'])->prefix('apps')->name('apps.')->group(function () {
    Route::prefix('surgicare')->name('surgicare.')->group(function () {
        Route::middleware('role:patient')->prefix('patient')->name('patient.')->group(function () {
            Route::get('/', PatientPortalDashboardController::class)->name('index');
            Route::post('/welcome', DismissPatientPortalWelcomeController::class)->name('welcome.dismiss');
            Route::middleware('patient.portal.discharged')->group(function () {
                Route::post('/understanding-check', SubmitPatientUnderstandingCheckController::class)->name('understanding-check.store');
                Route::post('/checklist', SavePatientGuideChecklistController::class)->name('checklist.store');
                Route::post('/checklist/finalize', SubmitPatientGuideChecklistController::class)->name('checklist.finalize');
                Route::post('/family-question-notes', SavePatientFamilyQuestionNotesController::class)->name('family-question-notes.store');
            });
            Route::middleware('patient.portal.guide')->group(function () {
                Route::get('/pre-operative', PatientPreOpGuideController::class)->name('pre-operative');
                Route::get('/post-operative', PatientPostOpGuideController::class)->name('post-operative');
                Route::get('/family-support', PatientFamilyGuideController::class)->name('family-support');
                Route::get('/understanding-check/pre-operative', [PatientUnderstandingCheckController::class, 'preOperative'])
                    ->name('understanding-check.pre-operative');
                Route::get('/understanding-check/post-operative', [PatientUnderstandingCheckController::class, 'postOperative'])
                    ->name('understanding-check.post-operative');
                Route::get('/understanding-check', [PatientUnderstandingCheckController::class, 'legacyRedirect'])
                    ->name('understanding-check');
            });

            Route::redirect('/sebelum-operasi', '/apps/surgicare/patient/pre-operative', 301);
            Route::redirect('/setelah-operasi', '/apps/surgicare/patient/post-operative', 301);
            Route::redirect('/keluarga', '/apps/surgicare/patient/family-support', 301);
            Route::redirect('/cek-pemahaman', '/apps/surgicare/patient/understanding-check/pre-operative', 301);
        });

        Route::middleware('role:nurse,doctor,superadmin,admin')->group(function () {
            Route::get('/', SurgicareDashboardController::class)->name('index');
            Route::get('/dashboard/incomplete-patients/data', SurgicareDashboardIncompletePatientsDataController::class)
                ->name('dashboard.incomplete-patients.data');
            Route::get('/patients/data', SurgicareListPatientsDataController::class)->name('patients.data');
            Route::get('/patients', SurgicarePatientListController::class)->name('patients.index');
            Route::get('/guide-content', [PatientGuideContentController::class, 'index'])->name('guide-content.index');
            Route::put('/guide-content', SavePatientGuideContentController::class)->name('guide-content.update');
            Route::post('/guide-content/reset', ResetPatientGuideContentController::class)->name('guide-content.reset');
            Route::get('/guide-quiz', [PatientGuideQuizController::class, 'index'])->name('guide-quiz.index');
            Route::put('/guide-quiz', SavePatientGuideQuizController::class)->name('guide-quiz.update');
            Route::post('/guide-quiz/reset', ResetPatientGuideQuizController::class)->name('guide-quiz.reset');
            Route::get('/monitoring', [PatientAccountMonitoringController::class, 'index'])->name('monitoring.index');
            Route::get('/monitoring/{patient}/pre-operative-checklist', [PatientAccountMonitoringController::class, 'preOperativeChecklist'])
                ->where('patient', '[A-Za-z0-9-]+')
                ->name('monitoring.pre-operative-checklist');
            Route::get('/monitoring/{patient}/post-operative-checklist', [PatientAccountMonitoringController::class, 'postOperativeChecklist'])
                ->where('patient', '[A-Za-z0-9-]+')
                ->name('monitoring.post-operative-checklist');
            Route::get('/monitoring/{patient}/family-checklist', [PatientAccountMonitoringController::class, 'familyChecklist'])
                ->where('patient', '[A-Za-z0-9-]+')
                ->name('monitoring.family-checklist');
            Route::get('/monitoring/{patient}/understanding-check', [PatientAccountMonitoringController::class, 'understandingCheck'])
                ->where('patient', '[A-Za-z0-9-]+')
                ->name('monitoring.understanding-check');
        });
    });
    Route::prefix('angsmart')->name('angsmart.')->middleware('role:nurse,superadmin,admin')->group(function () {
        Route::get('/', AngsmartDashboardController::class)->name('index');
        Route::get('/patients/data', AngsmartListPatientsDataController::class)->name('patients.data');
        Route::get('/patients', AngsmartPatientListController::class)->name('patients.index');
        Route::get('/nursing-care', [AngsmartNursingCareController::class, 'index'])
            ->name('nursing-care.index');
        Route::get('/patients/{patient}/nursing-care/panel', [AngsmartNursingCareController::class, 'panel'])
            ->where('patient', '[A-Za-z0-9-]+')
            ->name('patients.nursing-care.panel');
        Route::get('/patients/{patient}/nursing-care', AngsmartNursingCareController::class)
            ->where('patient', '[A-Za-z0-9-]+')
            ->name('patients.nursing-care');
        Route::post('/patients/{patient}/nursing-care', AngsmartStoreNursingCareController::class)
            ->name('patients.nursing-care.store');
        Route::patch('/patients/{patient}/nursing-care/{nursingCare}', AngsmartUpdateNursingCareController::class)
            ->scopeBindings()
            ->name('patients.nursing-care.update');
        Route::delete('/patients/{patient}/nursing-care/{nursingCare}', AngsmartDestroyNursingCareController::class)
            ->scopeBindings()
            ->name('patients.nursing-care.destroy');
        Route::get('/handover', AngsmartHandoverController::class)->name('handover.index');
        Route::post('/handover', AngsmartStoreShiftReportController::class)->name('handover.store');
        Route::get('/reports', AngsmartReportController::class)->name('reports.index');
    });
    Route::prefix('ansafe')->name('ansafe.')->group(function () {
        Route::middleware('role:patient')->prefix('patient')->name('patient.')->group(function () {
            Route::get('/', AnsafePatientPortalController::class)->name('index');
            Route::get('/family-monitoring', AnsafePatientFamilyMonitoringController::class)->name('family-monitoring');
            Route::post('/family-monitoring/checklist', AnsafeStorePatientFamilyMonitoringChecklistController::class)
                ->name('family-monitoring.checklist.store');
            Route::post('/engagement', AnsafeStorePatientEngagementController::class)->name('engagement.store');
        });

        Route::middleware('role:nurse,superadmin,admin')->group(function () {
            Route::get('/', AnsafeDashboardController::class)->name('index');
            Route::get('/patients/data', AnsafeListPatientsDataController::class)->name('patients.data');
            Route::get('/patients', AnsafePatientListController::class)->name('patients.index');
            Route::get('/patients/lookup', AnsafePatientLookupController::class)
                ->middleware('throttle:60,1')
                ->name('patients.lookup');
            Route::get('/education', AnsafeEducationController::class)->name('education.index');
            Route::get('/education/create', AnsafeEducationCreateController::class)->name('education.create');
            Route::post('/education', AnsafeEducationStoreController::class)->name('education.store');
            Route::get('/education/{video}', AnsafeEducationShowController::class)
                ->where('video', '[A-Za-z0-9_-]+')
                ->name('education.show');
            Route::patch('/education/{video}', AnsafeEducationUpdateController::class)
                ->where('video', '[A-Za-z0-9_-]+')
                ->name('education.update');
            Route::patch('/education/{video}/unpublish', AnsafeEducationUnpublishController::class)
                ->where('video', '[A-Za-z0-9_-]+')
                ->name('education.unpublish');
            Route::patch('/education/{video}/publish', AnsafeEducationPublishController::class)
                ->where('video', '[A-Za-z0-9_-]+')
                ->name('education.publish');
            Route::delete('/education/{video}', AnsafeEducationDestroyController::class)
                ->where('video', '[A-Za-z0-9_-]+')
                ->name('education.destroy');
            Route::get('/patients/{patient}/family-monitoring', AnsafeFamilyMonitoringController::class)
                ->name('patients.family-monitoring');
            Route::get('/family-monitoring-content', AnsafeFamilyMonitoringContentController::class)
                ->name('family-monitoring-content.index');
            Route::put('/family-monitoring-content', AnsafeSaveFamilyMonitoringContentController::class)
                ->name('family-monitoring-content.update');
            Route::post('/family-monitoring-content/reset', AnsafeResetFamilyMonitoringContentController::class)
                ->name('family-monitoring-content.reset');
        });
    });
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/password-reset-link', [ProfileController::class, 'sendPasswordResetLink'])
        ->middleware('throttle:6,1')
        ->name('profile.password-reset-link');
});

require __DIR__.'/auth.php';
