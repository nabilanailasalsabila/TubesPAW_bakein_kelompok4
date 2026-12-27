<?php

namespace App\Http\Controllers\Pembayaran;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pembayaran\PaymentMethodRequest;
use App\Models\PaymentMethod;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class MetodeBayarController extends Controller
{
    public function index(Request $request): View
    {
        $methods = PaymentMethod::withCount('payments')
            ->when($request->filled('type'), fn ($q) => $q->where('type', $request->input('type')))
            ->orderBy('type')->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('pembayaran.metode.index', compact('methods'));
    }

    public function create(): View
    {
        return view('pembayaran.metode.form', [
            'method' => new PaymentMethod([
                'type' => 'transfer',
                'for_online' => true,
                'is_active' => true
            ])
        ]);
    }

    public function store(PaymentMethodRequest $request): RedirectResponse
    {
        $data = $this->payload($request);

        if ($request->hasFile('qris_image')) {
            $data['qris_image'] = $request->file('qris_image')->store('qris', 'public');
        }

        $method = PaymentMethod::create($data);

        return redirect()->route('metode-bayar.index')
            ->with('success', 'Metode '.$method->name.' berhasil ditambahkan.');
    }

    public function show(PaymentMethod $metode): RedirectResponse
    {
        return redirect()->route('metode-bayar.edit', $metode);
    }

    public function edit(PaymentMethod $metode): View
    {
        return view('pembayaran.metode.form', ['method' => $metode]);
    }

    public function update(PaymentMethodRequest $request, PaymentMethod $metode): RedirectResponse
    {
        $data = $this->payload($request);

        if ($request->hasFile('qris_image')) {
            if ($metode->qris_image) {
                Storage::disk('public')->delete($metode->qris_image);
            }

            $data['qris_image'] = $request->file('qris_image')->store('qris', 'public');
        }

        $metode->update($data);

        return redirect()->route('metode-bayar.index')
            ->with('success', 'Metode '.$metode->name.' berhasil diperbarui.');
    }

    public function destroy(PaymentMethod $metode): RedirectResponse
    {
        if ($metode->payments()->exists()) {
            return back()->with('error', 'Metode '.$metode->name.' sudah dipakai di transaksi. Nonaktifkan saja agar riwayat tetap utuh.');
        }

        if ($metode->qris_image) {
            Storage::disk('public')->delete($metode->qris_image);
        }

        $metode->delete();

        return redirect()->route('metode-bayar.index')
            ->with('success', 'Metode '.$metode->name.' dihapus.');
    }

    private function payload(PaymentMethodRequest $request): array
    {
        $data = $request->safe()->except('qris_image');

        if ($data['type'] !== 'transfer') {
            $data['bank_name'] = $data['account_number'] = $data['account_name'] = null;
        }

        return $data;
    }
}