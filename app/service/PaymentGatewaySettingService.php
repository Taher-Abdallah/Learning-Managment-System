<?php

namespace App\service;

use App\Models\PaymentSetting;
use Illuminate\Support\Facades\Cache;

class PaymentGatewaySettingService
{
    public function getSettings()
    {
        return Cache::rememberForever('gatwaySetting', function () {
            return PaymentSetting::pluck('value', 'key')->toArray();
        });
    }

    public function setGlobalSettings()
    {
        $settings = $this->getSettings();
        config()->set('gatway_settings', $settings);
    }
}
