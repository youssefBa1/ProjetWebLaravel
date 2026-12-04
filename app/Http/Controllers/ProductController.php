<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(): View
    {
        return view('shop.index', ['products' => Product::with('media')->where('stock', '>', 0)->latest()->paginate(12)]);
    }

    public function show(Product $product): View
    {
        return view('shop.show', ['product' => $product->load('media')]);
    }
}
