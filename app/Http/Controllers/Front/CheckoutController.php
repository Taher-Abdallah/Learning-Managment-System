<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Traits\CartTotal;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    use CartTotal;
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        $carts = Cart::with('course')
            ->where('user_id', auth()->id())
            ->get();

        $total =$this->calculateCartTotal($carts);
        return view('front.pages.checkout.index', compact('carts', 'total'));
    }
}
