<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;
        $query = Order::with(['user', 'orderDetails.product']);

        if ($search) {
            $query->where('order_code', 'like', '%' . $search . '%');
        }

        $orders = $query->orderBy('created_at', 'desc')->get();

        return view('admin.orders.index', compact('orders', 'search'));
    }

    public function customerIndex()
{
    $orders = Order::with('orderDetails.product')
        ->where('user_id', auth()->id())
        ->orderBy('created_at', 'desc')
        ->get();

    return view('customer.orders.index', compact('orders'));
}
    
}
