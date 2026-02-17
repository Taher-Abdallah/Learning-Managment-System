<?php

namespace App\Livewire\Cart;

use App\Models\Cart;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class AddToCart extends Component
{
    public $courseId;

    public function mount($courseId)
    {
        $this->courseId = $courseId;
    }
    protected $listeners = ['cartUpdated' => 'loadCart'];

    public function create()
    {
        if ($this->existInCart()) {
            return;
        }
        if (!Auth::check()) {
            return redirect()->route('login');
        }
        Cart::updateOrCreate(
            [
                'user_id' => Auth::id(),
                'course_id' => $this->courseId,
            ],
            [
                'qty' => 1
            ]
        );

        // 🔥 إطلاق Event لتحديث أي Cart Component آخر
        $this->dispatch('cartUpdated');

        $this->addedSuccessfully();
    }

    public function existInCart()
    {
        $cart = Cart::where('user_id', Auth::id())->where('course_id', $this->courseId)->exists();
        if ($cart) {
            $this->dispatch('showSweetAlert', [
                'title' => 'Already in Cart',
                'text' => 'This course is already in your cart',
                'icon' => 'info'
            ]);
            return true;
        }

        return false;
    }

    public function addedSuccessfully()
    {
        $this->dispatch('showSweetAlert', [
            'title' => 'Added!',
            'text' => 'Course added to cart successfully',
            'icon' => 'success'
        ]);
    }

    public function render()
    {
        return view('livewire.cart.add-to-cart');
    }
}
