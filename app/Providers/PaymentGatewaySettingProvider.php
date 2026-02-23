<?php

namespace App\Providers;

use App\service\PaymentGatewaySettingService;
use Illuminate\Support\ServiceProvider;

class PaymentGatewaySettingProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->singleton('PaymentGatewaySettingService', function ($app) {
            return new PaymentGatewaySettingService();
        });
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        $paymentGatewaySettingService = $this->app->make('PaymentGatewaySettingService');
        $paymentGatewaySettingService->setGlobalSettings();
    }
}
