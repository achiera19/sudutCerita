<?php

namespace App\Providers;

use App\Models\StoryFollowUp;
use App\Models\StoryResponse;
use App\Observers\StoryFollowUpObserver;
use App\Observers\StoryResponseObserver;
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
        StoryFollowUp::observe(StoryFollowUpObserver::class);
        StoryResponse::observe(StoryResponseObserver::class);
    }
}
