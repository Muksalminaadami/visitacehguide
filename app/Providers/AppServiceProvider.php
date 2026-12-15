<?php

namespace App\Providers;

use App\Http\Controllers\DestinationController;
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
        View::composer('layouts.app', static function (BladeView $view): void {
            $view->with('bookmarkSummary', DestinationController::buildBookmarkSummary());
        });
    }
}
