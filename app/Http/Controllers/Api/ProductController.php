<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProductResource;
use App\Models\Product;

class ProductController extends Controller
{
    public function index()
    {
        return ProductResource::collection(Product::with('media')->where('stock', '>', 0)->paginate(20));
    }

    public function show(Product $product): ProductResource
    {
        return new ProductResource($product->load('media'));
    }
}
