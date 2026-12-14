<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function home()
    {
        $products = Product::with('category')->get();
        $categories = Category::orderBy('name')->get();

        return view('home', compact('products', 'categories'));
    }

    public function index(Request $request)
    {
        $search = $request->search;
        $categoryId = $request->category;

        $query = Product::with('category');

        if ($search) {
            $query->where('name', 'like', '%' . $search . '%');
        }

        if ($categoryId) {
            $query->where('category_id', $categoryId);
        }

        $products = $query->get();
        $categories = Category::orderBy('name')->get();

        return view('products.index', compact(
            'products',
            'categories',
            'search',
            'categoryId'
        ));
    }

    public function show(Product $product)
    {
        $product->load('category');

        return view('products.detail', compact('product'));
    }
}
