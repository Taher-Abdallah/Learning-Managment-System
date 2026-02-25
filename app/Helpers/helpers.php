<?php

namespace App\Helpers;

if (!function_exists('calculate_commission')) {
    function calculate_commission($amount, $percentage)
    {
        return $amount == 0 ? 0 : ($amount * $percentage) / 100;
    }
}
