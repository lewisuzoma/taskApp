<?php

namespace App\Providers;

use App\Models\Task;
use App\Models\TaskList;
use App\Policies\TaskPolicy;
use App\Policies\TaskListPolicy;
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
         // Register policies here
        Gate::policy(Task::class, TaskPolicy::class);
        Gate::policy(TaskList::class, TaskListPolicy::class);
    }
}
