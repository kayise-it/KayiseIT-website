<?php

namespace Kayise\CustomerCrm;

use Illuminate\Routing\Router;
use Illuminate\Support\ServiceProvider;
use Kayise\CustomerCrm\Console\Commands\ImportKitLeadsCommand;
use Kayise\CustomerCrm\Http\Middleware\AuthenticateCrmM2m;
use Kayise\CustomerCrm\Services\CommissionCalculator;
use Kayise\CustomerCrm\Services\CommissionService;
use Kayise\CustomerCrm\Services\CompanyService;
use Kayise\CustomerCrm\Services\CustomerService;

class CustomerCrmServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/customer_crm.php', 'customer_crm');

        $this->app->singleton(CustomerService::class);
        $this->app->singleton(CompanyService::class);
        $this->app->singleton(CommissionCalculator::class);
        $this->app->singleton(CommissionService::class);
    }

    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__.'/../database/migrations');

        $this->publishes([
            __DIR__.'/../config/customer_crm.php' => config_path('customer_crm.php'),
        ], 'customer-crm-config');

        /** @var Router $router */
        $router = $this->app->make('router');
        $router->aliasMiddleware('crm.m2m', AuthenticateCrmM2m::class);

        $this->loadRoutesFrom(__DIR__.'/../routes/api.php');

        if ($this->app->runningInConsole()) {
            $this->commands([
                ImportKitLeadsCommand::class,
            ]);
        }
    }
}
