<?php

declare(strict_types=1);

namespace App\Providers;

use App\Models\Order;
use App\Models\Post;
use App\Models\User;
use App\Policies\AdminResourcePolicy;
use App\Services\RedactedActivityLogger;
use Panelume\Panel\Panel;
use Panelume\Services\ActivityLogger;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(ActivityLogger::class, RedactedActivityLogger::class);
    }

    public function boot(): void
    {
        Gate::define('accessFastPanel', static fn (User $user, Panel $panel): bool => $panel->id === 'admin' && $user->canAccessAdminPanel());
        Gate::define('executeFastPanelActions', static fn (User $user): bool => $user->canAccessAdminPanel());
        foreach ([User::class, Post::class, Order::class] as $model) {
            Gate::policy($model, AdminResourcePolicy::class);
        }
    }
}
