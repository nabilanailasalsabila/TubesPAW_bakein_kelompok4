<?php

namespace App\Http\Controllers\Katalog;

use App\Http\Controllers\Controller;
use App\Http\Requests\Katalog\CategoryRequest;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\View\View;

/**
 * CRUD Kategori. Pemilik: Galih Irgy Fachridza
 */
class KategoriController extends Controller
{
    public function index(): View
    {
        return view('katalog.kategori.index', [
            'categories' => Category::withCount('products')->orderBy('name')->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('katalog.kategori.form', ['category' => new Category]);
    }

    public function store(CategoryRequest $request): RedirectResponse
    {
        Category::create(
            $request->validated() + ['slug' => Str::slug($request->input('name'))]
        );

        return redirect()->route('kategori.index')->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function show(Category $kategori): RedirectResponse
    {
        return redirect()->route('kategori.edit', $kategori);
    }

    public function edit(Category $kategori): View
    {
        return view('katalog.kategori.form', ['category' => $kategori]);
    }

    public function update(CategoryRequest $request, Category $kategori): RedirectResponse
    {
        $kategori->update(
            $request->validated() + ['slug' => Str::slug($request->input('name'))]
        );

        return redirect()->route('kategori.index')->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Category $kategori): RedirectResponse
    {
        if ($kategori->products()->withTrashed()->exists()) {
            return back()->with('error', 'Kategori masih dipakai produk. Pindahkan atau hapus produknya dulu.');
        }

        $kategori->delete();

        return redirect()->route('kategori.index')->with('success', 'Kategori berhasil dihapus.');
    }
}