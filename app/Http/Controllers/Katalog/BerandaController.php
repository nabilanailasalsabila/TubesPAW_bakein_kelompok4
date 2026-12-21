<?php

namespace App\Http\Controllers\Katalog;

use App\Http\Controllers\Controller;
use App\Models\CakeSize;
use App\Models\Product;
use Illuminate\View\View;

class BerandaController extends Controller
{
    public function __invoke(): View
    {
        return view('katalog.beranda', [
            'designs' => Product::active()
                ->where('is_custom_design', true)
                ->latest('id')
                ->take(4)
                ->get(),
            'readyProducts' => Product::active()
                ->where('is_custom_design', false)
                ->where('stock', '>', 0)
                ->with('category')
                ->take(4)
                ->get(),
            'startPrice' => CakeSize::where('is_active', true)->min('price'),
        ]);
    }
}