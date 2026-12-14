<?php

namespace App\Providers;

use App\Models\User;
use App\Policies\AdminPolicy;
use App\Policies\KepsekPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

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
        Gate::define('access-admin', [AdminPolicy::class, 'accessAdmin']);
        Gate::define('verify-registrations', [AdminPolicy::class, 'verifyRegistrations']);
        Gate::define('manage-payments', [AdminPolicy::class, 'managePayments']);
        Gate::define('manage-academic-years', [AdminPolicy::class, 'manageAcademicYears']);
        Gate::define('manage-staff', [AdminPolicy::class, 'manageStaff']);
        Gate::define('manage-news-events-admin', [AdminPolicy::class, 'manageNewsEvents']);
        Gate::define('edit-school-profile', [AdminPolicy::class, 'editSchoolProfile']);

        Gate::define('access-kepsek', [KepsekPolicy::class, 'accessKepsek']);
        Gate::define('approve-registrations', [KepsekPolicy::class, 'approveRegistrations']);
        Gate::define('manage-achievements', [KepsekPolicy::class, 'manageAchievements']);
        Gate::define('manage-news-events-kepsek', [KepsekPolicy::class, 'manageNewsEvents']);
        Gate::define('manage-curriculum', [KepsekPolicy::class, 'manageCurriculum']);
        Gate::define('manage-facilities', [KepsekPolicy::class, 'manageFacilities']);
        Gate::define('view-school-profile', [KepsekPolicy::class, 'viewSchoolProfile']);

        // Default policy for User model
        Gate::policy(User::class, function (User $user, string $ability) {
            if ($user->peran === 'admin') {
                return app(AdminPolicy::class)->{$ability}($user) ?? false;
            }
            if ($user->peran === 'kepsek') {
                return app(KepsekPolicy::class)->{$ability}($user) ?? false;
            }
            return false;
        });
    }
}
