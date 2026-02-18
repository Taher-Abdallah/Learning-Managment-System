<?php

namespace App\service;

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
                    'price' => $item->course->price,
                ]);

                Enrollment::create([
                    'user_id' => $userId,
                    'course_id' => $item->course_id,
                    'instructor_id' => $item->course->instructor_id,
                ]);
            }

            $cart->delete();

        } catch (\Exception $e) {
            throw $e; 
        }
    }
 
}
