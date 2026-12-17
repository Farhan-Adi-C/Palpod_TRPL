<?php

namespace App\Providers;

use App\Enums\UserRole;
use App\Models\Comment;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\View\View as BladeView;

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
        Gate::define('view-youtube-analytics', fn (User $user): bool => $user->hasRole(
            UserRole::SuperAdmin,
            UserRole::ContentManager,
        ));

        Gate::define('manage-content', fn (User $user): bool => $user->hasRole(
            UserRole::SuperAdmin,
            UserRole::ContentManager,
        ));

        Gate::define('manage-operations', fn (User $user): bool => $user->hasRole(
            UserRole::SuperAdmin,
            UserRole::OperationsManager,
        ));

        Gate::define('manage-google-integration', fn (User $user): bool => $user->isSuperAdmin());

        View::composer('components.admin.sidebar', function (BladeView $view): void {
            /** @var User|null $authUser */
            $authUser = auth()->user();

            $pendingCommentsCount = $authUser !== null && $authUser->can('viewAny', Comment::class)
                ? Comment::query()->pending()->count()
                : 0;

            $view->with('pendingCommentsCount', $pendingCommentsCount);
        });
    }
}
