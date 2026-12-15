<?php

namespace App\Providers;

use App\Models\User;
use App\Policies\PatientPortalUserPolicy;
use App\Policies\StaffNurseUserPolicy;
use App\Support\Auth\ProfileReturn;
use App\Support\Integration\IntegrationNurseListRepository;
use App\Support\Integration\IntegrationPatientListRepository;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\View\View as ViewInstance;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::define('forcePortalUserPasswordReset', function (User $actor, User $subject): bool {
            if ($subject->isNurse()) {
                $result = app(StaffNurseUserPolicy::class)->forcePasswordReset($actor, $subject);

                return $result === true;
            }

            if ($subject->isPatient()) {
                $result = app(PatientPortalUserPolicy::class)->forcePasswordReset($actor, $subject);

                return $result === true;
            }

            return false;
        });

        Gate::define('resolvePortalPasswordTicket', function (User $actor): bool {
            return $actor->isSuperAdmin();
        });

        View::composer('components.mdp.nurse-sidebar', function ($view): void {
            $count = 0;

            if (auth()->check() && auth()->user()->isSuperAdmin()) {
                $count = app(IntegrationNurseListRepository::class)->passwordAttentionCount();
            }

            $view->with('passwordAttentionCount', $count);
        });

        View::composer('components.mdp.sidebar', function ($view): void {
            $count = 0;

            if (auth()->check()) {
                $count = app(IntegrationPatientListRepository::class)->passwordAttentionCount();
            }

            $view->with('passwordAttentionCount', $count);
        });

        View::composer([
            'layouts.angsmart',
            'layouts.ansafe',
            'layouts.surgicare',
            'layouts.mdp',
            'layouts.surgicare-patient',
        ], function (ViewInstance $view): void {
            $request = request();

            if (! ProfileReturn::isRememberable($request)) {
                return;
            }

            $pageTitle = $view->getData()['pageTitle'] ?? null;

            if (! is_string($pageTitle) || trim($pageTitle) === '') {
                return;
            }

            ProfileReturn::remember($request->fullUrl(), $pageTitle);
        });
    }
}
