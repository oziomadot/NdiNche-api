<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Database\Eloquent\Relations\Relation;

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
        Relation::enforceMorphMap([
        'partner'  => 'App\Models\Partner',
        'siblings'  => 'App\Models\Siblings',
        'parents'   => 'App\Models\Parents', // avoid using reserved keyword `Parent`
        'children'    => 'App\Models\Children',
    ]);
    }
}
