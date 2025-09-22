<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Document;
use App\Models\Incoming;
use App\Models\Employee;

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
        View::composer('layouts.sidebar', function ($view) {
            $view->with([
                'documentCount' => Document::count(),
                'incomingCount' => Incoming::count(),
                'employeeCount' => Employee::count(),
            ]);
        });
        // View::composer('layouts.sidebar', function ($view) {
        //     $view->with('documentCount', Document::count());
        // });

        // View::composer('layouts.sidebar', function ($view) {
        //     $view->with('incomingCount', Incoming::count());
        // });
    }
}
