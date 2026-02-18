<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\service\OrderService;
use App\Traits\CartTotal;
use Illuminate\Http\Request;
use Srmklive\PayPal\Services\PayPal as PayPalClient;

class PaymentController extends Controller
{
    use CartTotal;

    public function payWithPaypal(Request $request)
    {
        $provider = new PayPalClient;
        $provider->getAccessToken();
        $paybalAmount = $this->calculateCartTotal(auth()->user()->carts);
        $response = $provider->createOrder([
            "intent" => "CAPTURE",
            "application_context" => [
                "return_url" => route('paypal.success'),
                "cancel_url" => route('paypal.cancel'),
            ],
            "purchase_units" => [
                [
                    "amount" => [
                        "currency_code" => config('paypal.currency'),
                        "value" => number_format($paybalAmount, 2)
                    ]
                ]
            ]
        ]);

        if (isset($response['id']) && $response['id'] != null) {
            // redirect to approve href
            foreach ($response['links'] as $link) {
                if ($link['rel'] == 'approve') {
                    return redirect()->away($link['href']);
                }
            }
        }
    }

    public function paybalSuccess(Request $request)
    {

        $provider = new PayPalClient;
        $provider->getAccessToken();
        $response = $provider->capturePaymentOrder($request->token);

        if (isset($response['status']) && $response['status'] == 'COMPLETED') {
            $capture = $response['purchase_units'][0]['payments']['captures'][0];
            $transactionId = $response['id'];
            $paidAmount = $capture['amount']['value'];
            $currency = $capture['amount']['currency_code'];

            try {
            OrderService::createOrder('completed',
             auth()->id(), 
              $transactionId, $paidAmount, $currency, 'paypal');
            return redirect()->route('cart.index')->with('success', 'Payment successful! Your order has been placed.');
            } catch (\Throwable $th) {
                return redirect()->route('cart.index')->with('error', 'Order creation failed: ' . $th->getMessage());
                }
            
        }

    }
}
