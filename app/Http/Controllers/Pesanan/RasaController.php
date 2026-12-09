<?php

namespace App\Http\Controllers\Pesanan;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pesanan\FlavorRequest;
use App\Models\Flavor;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * CRUD Rasa kue. Pemilik: Nabila Naila Salsabila
 */
class RasaController extends Controller
{
    public function index(): View
    {
        return view('pesanan.rasa.index', ['flavors' => Flavor::withCount('orderItems')->orderBy('name')->paginate(10)]);
    }

    public function create(): View
    {
        return view('pesanan.rasa.form', ['flavor' => new Flavor(['color' => '#8b5e3c', 'is_active' => true, 'extra_price' => 0])]);
    }

    public function store(FlavorRequest $request): RedirectResponse
    {
        Flavor::create($request->validated());

        return redirect()->route('rasa.index')->with('success', 'Rasa baru berhasil ditambahkan.');
    }

    public function show(Flavor $rasa): RedirectResponse
    {
        return redirect()->route('rasa.edit', $rasa);
    }

    public function edit(Flavor $rasa): View
    {
        return view('pesanan.rasa.form', ['flavor' => $rasa]);
    }

    public function update(FlavorRequest $request, Flavor $rasa): RedirectResponse
    {
        $rasa->update($request->validated());

        return redirect()->route('rasa.index')->with('success', 'Rasa berhasil diperbarui.');
    }

    public function destroy(Flavor $rasa): RedirectResponse
    {
        if ($rasa->orderItems()->exists()) {
            return back()->with('error', 'Rasa ini sudah dipakai di pesanan. Nonaktifkan saja agar tidak muncul di form pesan.');
        }

        $rasa->delete();

        return redirect()->route('rasa.index')->with('success', 'Rasa berhasil dihapus.');
    }
}