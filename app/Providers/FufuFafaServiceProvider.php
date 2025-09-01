<?php

namespace App\Providers;

use App\Data\Fafa;
use App\Data\Fufu;
use App\Service\GreetingService;
use App\Service\GreetingServiceID;
use Illuminate\Contracts\Support\DeferrableProvider;
use Illuminate\Support\ServiceProvider;

class FufuFafaServiceProvider extends ServiceProvider implements DeferrableProvider
{
    public array $singletons = [
        GreetingService::class => GreetingServiceID::class
    ];

    /**
     * Register services.
     */
    public function register(): void
    {
        // echo "FufuFafaServiceProvider";
        $this->app->singleton(Fufu::class, function ($app){
            return new Fufu();
        });
        $this->app->singleton(Fafa::class, function ($app){
            return new Fafa($app->make(Fufu::class));
        });
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }

    public function provides(){
        return [GreetingService::class, Fufu::class, Fafa::class];
    }
}
