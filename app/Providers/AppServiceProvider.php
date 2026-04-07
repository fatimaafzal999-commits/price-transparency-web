<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;


class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {

        /**
         * Validation the Host in the request
         * Prevention of Host poisoning attack!
         */
        if (!request()->is('health-check')) {
            $appUrl = env('APP_URL');
            if (!is_null($appUrl)) {
                $appUrls = explode("//", $appUrl ?? '');

                $allowedHosts = [$appUrl ?? '', $appUrls[1] ?? ''];
                $currentHost = request()->getHttpHost();

                if (!in_array($currentHost, $allowedHosts))
                {
                    abort(404);
                }
            }
        }
        
        

        Schema::defaultStringLength(191);
    }
}
