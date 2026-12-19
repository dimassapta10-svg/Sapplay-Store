<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Product;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    public function index(Request $request)
    {
        $isBuyNow = $request->query('buy_now') == 1;

        if ($isBuyNow) {
            $cart = session()->get('buy_now_cart', []);
        } else {
            $cart = session()->get('cart', []);
        }

        if (empty($cart)) {
            return redirect()->route('cart.index')
                ->with('error', 'Keranjang masih kosong.');
        }

        $products = [];
        $total = 0;

        foreach ($cart as $id => $quantity) {
            $product = Product::find($id);

            if (!$product) {
                return redirect()->route('cart.index')
                    ->with('error', 'Produk tidak tersedia.');
            }

            if ($quantity > $product->stock) {
                return redirect()->route('cart.index')
                    ->with('error', 'Stok produk tidak mencukupi.');
            }

            $products[$id] = $product;
            $total = $total + ($product->price * $quantity);
        }

        return view('checkout.index', compact(
            'cart',
            'products',
            'total',
            'isBuyNow'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'recipient_name' => 'required|string|max:255',
            'phone' => 'required|string|max:30',
            'address' => 'required|string|max:1000',
            'checkout_type' => 'required|in:cart,buy_now'
        ]);

        $isBuyNow = $request->checkout_type == 'buy_now';

        if ($isBuyNow) {
            $cart = session()->get('buy_now_cart', []);
        } else {
            $cart = session()->get('cart', []);
        }

        if (empty($cart)) {
            return redirect()->route('cart.index')
                ->with('error', 'Keranjang masih kosong.');
        }

        $products = [];
        $total = 0;

        foreach ($cart as $id => $quantity) {
            $product = Product::find($id);

            if (!$product) {
                return back()->with('error', 'Produk tidak tersedia.');
            }

            if ($quantity > $product->stock) {
                return back()->with('error', 'Stok produk tidak mencukupi.');
            }

            $products[$id] = $product;
            $total = $total + ($product->price * $quantity);
        }

        $orderCode = 'SP' . date('YmdHis') . random_int(1000, 9999);

        while (Order::where('order_code', $orderCode)->exists()) {
            $orderCode = 'SP' . date('YmdHis') . random_int(1000, 9999);
        }

        $order = Order::create([
            'user_id' => auth()->id(),
            'order_code' => $orderCode,
            'total_price' => $total,
            'recipient_name' => $request->recipient_name,
            'phone' => $request->phone,
            'address' => $request->address
        ]);

        foreach ($cart as $id => $quantity) {
            $product = $products[$id];

            OrderDetail::create([
                'order_id' => $order->id,
                'product_id' => $product->id,
                'quantity' => $quantity,
                'price' => $product->price
            ]);

            $product->stock = $product->stock - $quantity;
            $product->save();
        }

        if ($isBuyNow) {
            session()->forget('buy_now_cart');
        } else {
            session()->forget('cart');
        }

        return redirect()->route('checkout.success')
            ->with('order_code', $order->order_code);
    }
}
