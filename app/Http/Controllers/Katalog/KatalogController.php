<?php

namespace App\Http\Controllers\Katalog;

use App\Http\Controllers\Controller;
use App\Models\CakeSize;
use App\Models\Category;
use App\Models\Flavor;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Use case APSI "Melihat Katalog Kue". Pemilik: Galih Irgy Fachridza
 */
class KatalogController extends Controller
{
    public function index(Request $request): View
    {
        $categories = Category::withCount(['products' => fn ($q) => $q->active()])
            ->orderBy('name')
            ->get();

        $products = Product::active()
            ->with('category')
            ->when($request->filled('kategori'), fn ($q) => $q->whereHas(
                'category',
                fn ($c) => $c->where('slug', $request->input('kategori'))
            ))
            ->when($request->filled('q'), fn ($q) => $q->where('name', 'like', '%'.$request->input('q').'%'))
            ->orderByDesc('is_custom_design')
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        return view('katalog.index', [
            'categories' => $categories,
            'products'   => $products,
            'startPrice' => CakeSize::where('is_active', true)->min('price'),
        ]);
    }

    public function show(Product $product): View
    {
        abort_unless($product->is_active, 404);

        return view('katalog.show', [
            'product' => $product->load('category'),
            'flavors' => Flavor::where('is_active', true)->get(),
            'sizes'   => CakeSize::where('is_active', true)->orderBy('diameter_cm')->get(),
            'related' => Product::active()
                ->where('id', '!=', $product->id)
                ->where('category_id', $product->category_id)
                ->take(4)
                ->get(),
        ]);
    }
}