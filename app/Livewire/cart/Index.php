<?php

namespace App\Livewire\Cart;

use App\Models\Cart;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Index extends Component
{
    public $carts = [];
    public $total = 0;

    public function mount()
    {
        $this->loadCart();
    }

    public function loadCart()
    {
        $cartItem = Cart::with('course')
            ->where('user_id', Auth::id())
            ->get();

        $total = $cartItem->sum(function ($cart) {
            return $cart->qty * ($cart->course->calculatePrice() ?? 0);
        });

        $this->total = $total;
        $this->carts = $cartItem;
    }

    public function removeFromCart($id)
    {
        Cart::where('id', $id)
            ->where('user_id', Auth::id())
            ->delete();

        $this->deletedSuccessfully();

        $this->loadCart();
    }
    public function deletedSuccessfully()
    {
        $this->dispatch('showSweetAlert', [
            'title' => 'Removed!',
            'text' => 'Course Deleted successfully from cart',
            'icon' => 'error'
        ]);
    }

    public function render()
    {
        return view('livewire.cart.index');
    }
}
