<?php

namespace App\Providers;

use App\Database\Connectors\WindowsNamedPipeMySqlConnector;
use App\Models\User;
use App\Policies\AdminPolicy;
use App\Policies\KepsekPolicy;
use Illuminate\Database\Connection;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Register custom MySQL connector for Windows named pipes
        $this->app->bind('db.connector.mysql', fn () => new WindowsNamedPipeMySqlConnector());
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
        Gate::define('manage-facilities-admin', [AdminPolicy::class, 'manageFacilities']);
        Gate::define('manage-curriculum-admin', [AdminPolicy::class, 'manageCurriculum']);
        Gate::define('manage-achievements-admin', [AdminPolicy::class, 'manageAchievements']);

        Gate::define('view-registrations', fn (User $user) => app(AdminPolicy::class)->viewRegistrations($user)
            || app(KepsekPolicy::class)->viewRegistrations($user));
        Gate::define('update-registrations', [AdminPolicy::class, 'updateRegistrations']);
        Gate::define('delete-registrations', [AdminPolicy::class, 'deleteRegistrations']);

        Gate::define('access-kepsek', [KepsekPolicy::class, 'accessKepsek']);
        Gate::define('approve-registrations', [KepsekPolicy::class, 'approveRegistrations']);
        Gate::define('manage-achievements-kepsek', [KepsekPolicy::class, 'manageAchievements']);
        Gate::define('manage-news-events-kepsek', [KepsekPolicy::class, 'manageNewsEvents']);
        Gate::define('manage-curriculum-kepsek', [KepsekPolicy::class, 'manageCurriculum']);
        Gate::define('manage-facilities-kepsek', [KepsekPolicy::class, 'manageFacilities']);
        Gate::define('view-school-profile', [KepsekPolicy::class, 'viewSchoolProfile']);

        // Shared public limiter: 30 requests/minute/IP across POST /daftar,
        // POST /cek-status and GET /cek-status/token/{no} (FR-011, BB-13).
        RateLimiter::for('public', function (Request $request) {
            return Limit::perMinute(30)
                ->by($request->ip())
                ->response(fn () => response('Terlalu banyak permintaan. Silakan coba lagi nanti.', 429));
        });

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
