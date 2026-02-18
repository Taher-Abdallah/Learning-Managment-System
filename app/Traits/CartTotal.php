<?php

namespace App\Traits;

trait CartTotal
{
    public function calculateCartTotal($carts)
    {
        return $carts->sum(function ($cart) {
            return $cart->qty * ($cart->course->calculatePrice() ?? 0);
        });
    }
}
