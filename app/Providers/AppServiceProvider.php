<?php

namespace App\Providers;

use App\Models\AcademicYear;
use App\Models\StudentEnrollment;
use App\Observers\AcademicYearObserver;
use App\Observers\StudentEnrollmentObserver;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        Model::preventLazyLoading(! $this->app->isProduction());
        Model::preventSilentlyDiscardingAttributes(! $this->app->isProduction());

        // Phase 4 observers per Group G.6
        AcademicYear::observe(AcademicYearObserver::class);
        StudentEnrollment::observe(StudentEnrollmentObserver::class);
    }
}
