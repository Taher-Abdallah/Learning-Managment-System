<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\service\OrderService;
use App\Traits\CartTotal;
use Illuminate\Http\Request;
use Srmklive\PayPal\Services\PayPal as PayPalClient;
use Stripe\Checkout\Session;
use Stripe\Stripe;

class PaymentController extends Controller
{
    use CartTotal;


    public function paypalConfig()
    {
        return[
            'mode'    => config('gatway_settings.paypal_mode', 'sandbox'),

            'sandbox' => [
                'client_id'         =>config('gatway_settings.paypal_client_id'),
                'client_secret'     => config('gatway_settings.paypal_client_secret'),
                'app_id'            => 'APP-80W284485P519543T',
            ],
            'live' => [
                'client_id'         => config('gatway_settings.paypal_client_id'),
                'client_secret'     => config('gatway_settings.paypal_client_secret'),
                'app_id'            => config('gatway_settings.paypal_app_id'),
            ],

            'payment_action' => env('PAYPAL_PAYMENT_ACTION', 'Sale'), // Can only be 'Sale', 'Authorization' or 'Order'
            'currency'       => config('gatway_settings.currency', 'USD'),
            'locale'         => env('PAYPAL_LOCALE', 'en_US'),
            'notify_url'     => '',
            'validate_ssl'   => env('PAYPAL_VALIDATE_SSL', true), 
        ];
    }
    public function payWithPaypal(Request $request)
    {
        $provider = new PayPalClient($this->paypalConfig());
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

        $provider = new PayPalClient($this->paypalConfig());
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

    public function payWithStripe()
    {
        Stripe::setApiKey(config('gatway_settings.stripe_secret'));
        $stripeAmount = $this->calculateCartTotal(auth()->user()->carts);
        $stripeCount= count(auth()->user()->carts);
        $response = Session::create([
            'line_items' => [
                [
                'price_data' => [
                    'currency' => config('gatway_settings.currency'),
                    'product_data' => [
                        'name' => 'Course Purchase',
                    ],
                    'unit_amount' => $stripeAmount * 100,
                ],
                'quantity' => $stripeCount,
            ]
            ],
            'mode' => 'payment',
            'success_url' => route('stripe.success') . '?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => route('stripe.cancel'),
        ]);

        return redirect()->away($response->url);
    }

    public function stripeSuccess(Request $request)
    {
        Stripe::setApiKey(config('gatway_settings.stripe_secret'));
        $session = Session::retrieve($request->session_id);
        if ($session->payment_status === 'paid') {
            $transactionId = $session->payment_intent;
            $paidAmount = $session->amount_total / 100; // Convert back to dollars
            $currency = strtoupper($session->currency);

            try {
                OrderService::createOrder('completed', auth()->id(), $transactionId, $paidAmount, $currency, 'stripe');
                return redirect()->route('cart.index')->with('success', 'Payment successful! Your order has been placed.');
            } catch (\Throwable $th) {
                return redirect()->route('cart.index')->with('error', 'Order creation failed: ' . $th->getMessage());
            }
        }
    }

    public function stripeCancel()
    {
        return redirect()->route('cart.index')->with('error', 'Payment cancelled. Please try again.');
    }
}
