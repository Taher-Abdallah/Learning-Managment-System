<?php

namespace App\Livewire\Cart;

use App\Models\Cart;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class CartCountIcon extends Component
{
    public $cartCount = 0;
    protected $listeners = ['cartUpdated' => 'loadCartCount'];

    public function mount()
    {
        $this->loadCartCount();
    }

    public function loadCartCount()
    {
        $this->cartCount = Cart::where('user_id', Auth::id())->sum('qty');
    }

    public function render()
    {
        return view('livewire.cart.cart-count-icon');
    }
}
