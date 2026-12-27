<?php

namespace App\Http\Controllers\Pesanan;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pesanan\CakeSizeRequest;
use App\Models\CakeSize;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * CRUD Ukuran kue. Pemilik: Nabila Naila Salsabila
 */
class UkuranController extends Controller
{
    public function index(): View
    {
        return view('pesanan.ukuran.index', ['sizes' => CakeSize::withCount('orderItems')->orderBy('diameter_cm')->paginate(10)]);
    }

    public function create(): View
    {
        return view('pesanan.ukuran.form', ['size' => new CakeSize(['is_active' => true])]);
    }

    public function store(CakeSizeRequest $request): RedirectResponse
    {
        CakeSize::create($request->validated());

        return redirect()->route('ukuran.index')->with('success', 'Ukuran baru berhasil ditambahkan.');
    }

    public function show(CakeSize $ukuran): RedirectResponse
    {
        return redirect()->route('ukuran.edit', $ukuran);
    }

    public function edit(CakeSize $ukuran): View
    {
        return view('pesanan.ukuran.form', ['size' => $ukuran]);
    }

    public function update(CakeSizeRequest $request, CakeSize $ukuran): RedirectResponse
    {
        $ukuran->update($request->validated());

        return redirect()->route('ukuran.index')->with('success', 'Ukuran berhasil diperbarui.');
    }

    public function destroy(CakeSize $ukuran): RedirectResponse
    {
        if ($ukuran->orderItems()->exists()) {
            return back()->with('error', 'Ukuran ini sudah dipakai di pesanan. Nonaktifkan saja agar tidak muncul di form pesan.');
        }

        $ukuran->delete();

        return redirect()->route('ukuran.index')->with('success', 'Ukuran berhasil dihapus.');
    }
}