<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(): View
    {
        $orders = Order::with('items')->latest()->get();

        return view('orders.index', [
            'orders' => $orders,
            'grandTotal' => '$'.number_format($orders->sum(fn (Order $order) => $order->totalCents()) / 100, 2),
        ]);
    }
}
