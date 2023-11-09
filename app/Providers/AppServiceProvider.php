<?php

namespace App\Providers;

use App\Models\Profile;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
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
        View::composer('layouts.admin', function ($view) {
            $remark_counts = Profile::where('admin_remark', '!=', null)->where('remark_status', 1)->count();
            $submitted_remarks = Profile::where('admin_remark', '!=', null)->where('remark_status', 1)->paginate(5);
            $view->with(['remark_counts' => $remark_counts, 'submitted_remarks' => $submitted_remarks]);
        });
        Schema::defaultStringLength(191);
    }
}
