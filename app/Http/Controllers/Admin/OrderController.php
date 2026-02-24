<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with('user')->latest()->paginate(20);
        return view('admin.pages.order.index', compact('orders'));
    }

    public function show(Order $order)
    {
        return view('admin.pages.order.show', compact('order'));
    }
}
