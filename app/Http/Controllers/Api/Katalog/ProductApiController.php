<?php

namespace App\Http\Controllers\Api\Katalog;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/**
 * REST API Produk (GET). Pemilik: Galih Irgy Fachridza
 */
class ProductApiController extends Controller
{
    /** GET /api/v1/products?kategori=slug&q=kata */
    public function index(Request $request): AnonymousResourceCollection
    {
        $products = Product::active()
            ->with('category')
            ->when($request->filled('kategori'), fn ($q) => $q->whereHas(
                'category',
                fn ($c) => $c->where('slug', $request->input('kategori'))
            ))
            ->when($request->filled('q'), fn ($q) => $q->where('name', 'like', '%'.$request->input('q').'%'))
            ->orderBy('name')
            ->paginate(20);

        return ProductResource::collection($products);
    }

    /** GET /api/v1/products/{slug} */
    public function show(Product $product): ProductResource
    {
        abort_unless($product->is_active, 404);

        return new ProductResource($product->load('category'));
    }
}