<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orderItems = OrderItem::whereHas('course', function ($query) {
            $query->where('instructor_id', auth()->id());
        })->with('course')->paginate(25);
        return view('front.pages.instructor-dashboard.orders.index', compact('orderItems'));
    }
}
