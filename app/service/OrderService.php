<?php

namespace App\service;

use App\Helpers\GlobalHelpers;
use App\Models\Cart;
use App\Models\Enrollment;
use App\Models\Order;
use App\Models\OrderItem;
use DB;

class OrderService
{

    static function createOrder($status, $userId, $transactionId, $paidAmount, $currency, $paymentMethod)
    {

        try {

            $order = Order::create([
                'buyer_id' => $userId,
                'invoice_id' => uniqid('INV-'),
                'status' => $status,
                'transaction_id' => $transactionId,
                'paid_amount' => $paidAmount,
                'total_amount' => $paidAmount,
                'currency' => $currency,
                'payment_method' => $paymentMethod,
            ]);

            $cart= Cart::where('user_id', $userId);
            $cartItems = $cart->get();
            foreach ($cartItems as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'course_id' => $item->course_id,
                    'price' => $item->course->discount ? $item->course->price - $item->course->discount : $item->course->price,
                    'comission_rate'=> config('settings.instructor_commission'),
                ]);

                Enrollment::create([
                    'user_id' => $userId,
                    'course_id' => $item->course_id,
                    'instructor_id' => $item->course->instructor_id,
                ]);

                // add comission to instructor
                $instructor = $item->course->instructor;
                $comission = GlobalHelpers::calculateCommission($item->course->discount ? $item->course->price - $item->course->discount : $item->course->price, config('settings.instructor_commission'));
                $instructor->increment('wallet', $comission);
            }

            $cart->delete();

        } catch (\Exception $e) {
            throw $e; 
        }
    }
 
}
