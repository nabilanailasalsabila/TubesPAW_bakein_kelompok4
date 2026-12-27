<?php

namespace App\Http\Controllers\Katalog;

use App\Http\Controllers\Controller;
use App\Http\Requests\Katalog\StoreProductRequest;
use App\Http\Requests\Katalog\UpdateProductRequest;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

/**
 * CRUD Produk & Stok. Pemilik: Galih Irgy Fachridza
 */
class ProdukController extends Controller
{
    public function index(Request $request): View
    {
        $products = Product::with('category')
            ->when($request->filled('q'), fn ($q) => $q->where('name', 'like', '%'.$request->input('q').'%'))
            ->when($request->filled('kategori'), fn ($q) => $q->where('category_id', $request->input('kategori')))
            ->when($request->input('stok') === 'menipis', fn ($q) => $q
                ->where('is_custom_design', false)
                ->where('stock', '<=', 3))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('katalog.produk.index', [
            'products'   => $products,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('katalog.produk.create', [
            'product'    => new Product(['is_active' => true, 'stock' => 0]),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function store(StoreProductRequest $request): RedirectResponse
    {
        $data = $request->safe()->except('image');
        $data['slug'] = $this->uniqueSlug($data['name']);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('produk', 'public');
        }

        Product::create($data);

        return redirect()->route('produk.index')
            ->with('success', 'Produk "'.$data['name'].'" berhasil ditambahkan.');
    }

    public function show(Product $produk): RedirectResponse
    {
        return redirect()->route('produk.edit', $produk);
    }

    public function edit(Product $produk): View
    {
        return view('katalog.produk.edit', [
            'product'    => $produk,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function update(UpdateProductRequest $request, Product $produk): RedirectResponse
    {
        $data = $request->safe()->except(['image', 'remove_image']);

        if ($data['name'] !== $produk->name) {
            $data['slug'] = $this->uniqueSlug($data['name'], $produk->id);
        }

        if ($request->hasFile('image') || $request->boolean('remove_image')) {
            if ($produk->image) {
                Storage::disk('public')->delete($produk->image);
            }

            $data['image'] = $request->hasFile('image')
                ? $request->file('image')->store('produk', 'public')
                : null;
        }

        $produk->update($data);

        return redirect()->route('produk.index')
            ->with('success', 'Produk "'.$produk->name.'" berhasil diperbarui.');
    }

    public function destroy(Product $produk): RedirectResponse
    {
        // Soft delete: riwayat pesanan yang memakai produk ini tetap utuh.
        $produk->delete();

        return redirect()->route('produk.index')
            ->with('success', 'Produk "'.$produk->name.'" berhasil dihapus.');
    }

    private function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name);
        $slug = $base;
        $i = 2;

        while (
            Product::withTrashed()
                ->where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }
}