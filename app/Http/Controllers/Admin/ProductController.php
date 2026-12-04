<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductRequest;
use App\Models\Media;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(): View
    {
        return view('admin.products.index', ['products' => Product::with('media')->latest()->paginate(20)]);
    }

    public function create(): View
    {
        $this->authorize('manage', new Product);

        return view('admin.products.create', ['medias' => Media::orderBy('title')->get()]);
    }

    public function store(ProductRequest $request): RedirectResponse
    {
        $this->authorize('manage', new Product);
        $data = $request->validated();
        $this->validateFormat($data['media_id'], $data['format']);
        Product::create($data);

        return redirect()->route('admin.products.index')->with('success', 'Produit créé.');
    }

    public function edit(Product $product): View
    {
        $this->authorize('manage', $product);

        return view('admin.products.edit', ['product' => $product, 'medias' => Media::orderBy('title')->get()]);
    }

    public function update(ProductRequest $request, Product $product): RedirectResponse
    {
        $this->authorize('manage', $product);
        $data = $request->validated();
        $this->validateFormat($data['media_id'], $data['format']);
        $product->update($data);

        return redirect()->route('admin.products.index')->with('success', 'Produit mis à jour.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $this->authorize('manage', $product);
        if ($product->orderItems()->exists()) {
            return back()->withErrors(['product' => 'Un produit commandé ne peut pas être supprimé.']);
        }
        $product->delete();

        return back()->with('success', 'Produit supprimé.');
    }

    private function validateFormat(int $mediaId, string $format): void
    {
        $media = Media::findOrFail($mediaId);
        abort_if($format === 'vinyl' && $media->type !== 'album', 422, 'Un vinyle doit être associé à un album.');
        abort_if($format === 'bluray' && ! in_array($media->type, ['movie', 'tv_show'], true), 422, 'Un Blu-ray doit être associé à un film ou une série.');
    }
}
