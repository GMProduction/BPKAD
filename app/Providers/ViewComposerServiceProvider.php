<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Visit;

class ViewComposerServiceProvider extends ServiceProvider
{
    public function boot()
    {
        // Hanya layout 'base' yang menampilkan statistik (sebelumnya '*' = query diulang di setiap view/komponen)
        View::composer('base', function ($view) {
            $todayVisitors = Visit::whereDate('created_at', today())->count();
            $yesterday = Visit::whereDate('created_at', today()->subDay())->count();
            $thisMonth = Visit::whereYear('created_at', today()->year)
                ->whereMonth('created_at', today()->month)
                ->count();
            $totalVisitors = Visit::count();




            $view->with([
                'totalVisitors' => $totalVisitors,
                'todayVisitors' => $todayVisitors,
                'yesterdayVisitors' => $yesterday,
                'thisMonthVisitors' => $thisMonth,
            ]);
        });
    }

    public function register()
    {
        //
    }
}
