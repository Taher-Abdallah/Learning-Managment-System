<?php

namespace App\Helpers;

class GlobalHelpers
{
    public static function calculateCommission($amount, $percentage)
    {
        return $amount == 0 ? 0 : ($amount * $percentage) / 100;
    }
}
