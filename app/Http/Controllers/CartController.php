<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        $products = [];
        $total = 0;

        foreach ($cart as $id => $quantity) {
            $product = Product::find($id);

            if ($product) {
                $products[$id] = $product;
                $total = $total + ($product->price * $quantity);
            }
        }

        return view('cart.index', compact('cart', 'products', 'total'));
    }

    public function add(Request $request, Product $product)
    {
        $request->validate([
            'quantity' => 'nullable|integer|min:1'
        ]);

        if ($product->stock < 1) {
            return back()->with('error', 'Stok produk habis.');
        }

        $cart = session()->get('cart', []);
        $quantity = ($cart[$product->id] ?? 0) + ($request->quantity ?? 1);

        if ($quantity > $product->stock) {
            return back()->with('error', 'Jumlah pembelian melebihi stok tersedia.');
        }

        $cart[$product->id] = $quantity;
        session()->put('cart', $cart);

        return redirect()->route('cart.index')
            ->with('success', 'Produk berhasil ditambahkan ke keranjang.');
    }

    public function buyNow(Request $request, Product $product)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1'
        ]);

        if ($product->stock < 1) {
            return back()->with('error', 'Stok produk habis.');
        }

        if ($request->quantity > $product->stock) {
            return back()->with('error', 'Jumlah pembelian melebihi stok tersedia.');
        }

        session()->put('buy_now_cart', [
            $product->id => $request->quantity
        ]);

        return redirect()->route('checkout.index', ['buy_now' => 1]);
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1'
        ]);

        $cart = session()->get('cart', []);

        if (!isset($cart[$product->id])) {
            return redirect()->route('cart.index');
        }

        if ($request->quantity > $product->stock) {
            return back()->with('error', 'Jumlah pembelian melebihi stok tersedia.');
        }

        $cart[$product->id] = $request->quantity;
        session()->put('cart', $cart);

        return redirect()->route('cart.index')
            ->with('success', 'Jumlah produk berhasil diperbarui.');
    }

    public function remove(Product $product)
    {
        $cart = session()->get('cart', []);
        unset($cart[$product->id]);
        session()->put('cart', $cart);

        return redirect()->route('cart.index')
            ->with('success', 'Produk berhasil dihapus dari keranjang.');
    }
}
