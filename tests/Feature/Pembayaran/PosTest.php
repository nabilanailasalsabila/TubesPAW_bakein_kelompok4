<?php

namespace Tests\Feature\Pembayaran;

use App\Models\Order;
use App\Models\PaymentMethod;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Use case Melayani Transaksi POS dan Mencetak Struk. Pemilik: Davina Farodisa */
class PosTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedBakeIn();
    }

    public function test_halaman_kasir_tampil(): void
    {
        $this->actingAs($this->kasir())->get(route('kasir.index'))->assertOk()->assertSee('Keranjang');
    }

    public function test_transaksi_tunai_menghitung_pajak_kembalian_dan_stok(): void
    {
        $product = Product::where('is_custom_design', false)->where('stock', '>=', 2)->first();
        $stock = $product->stock;
        $total = $product->price * 2 + (int) round($product->price * 2 * 0.1);

        $this->actingAs($this->kasir())->post(route('kasir.store'), [
            'items' => [['product_id' => $product->id, 'qty' => 2]],
            'payment_method_id' => PaymentMethod::where('type', 'tunai')->first()->id,
            'cash_received' => $total + 5000,
        ])->assertRedirect(route('kasir.index'))->assertSessionHas('struk');

        $order = Order::where('channel', 'pos')->latest('id')->first();
        $this->assertStringStartsWith('POS-', $order->code);
        $this->assertSame('selesai', $order->status);
        $this->assertSame($total, $order->total);
        $this->assertSame(5000, $order->latestPayment->change_amount);
        $this->assertSame($stock - 2, $product->fresh()->stock);
    }

    public function test_uang_kurang_dan_stok_kurang_ditolak(): void
    {
        $product = Product::where('is_custom_design', false)->first();
        $tunai = PaymentMethod::where('type', 'tunai')->first()->id;

        $this->actingAs($this->kasir())->post(route('kasir.store'), [
            'items' => [['product_id' => $product->id, 'qty' => 1]],
            'payment_method_id' => $tunai,
            'cash_received' => 1000,
        ])->assertSessionHasErrors('cash_received');

        $this->actingAs($this->kasir())->post(route('kasir.store'), [
            'items' => [['product_id' => $product->id, 'qty' => $product->stock + 1]],
            'payment_method_id' => $tunai,
            'cash_received' => 99999999,
        ])->assertSessionHasErrors('items.0.qty');

        $this->actingAs($this->kasir())->post(route('kasir.store'), ['items' => []])->assertSessionHasErrors(['items', 'payment_method_id']);
    }

    public function test_produk_custom_tidak_bisa_dijual_di_pos(): void
    {
        $custom = Product::where('is_custom_design', true)->first();

        $this->actingAs($this->kasir())->post(route('kasir.store'), [
            'items' => [['product_id' => $custom->id, 'qty' => 1]],
            'payment_method_id' => PaymentMethod::where('type', 'qris')->first()->id,
        ])->assertSessionHasErrors('items.0.product_id');
    }

    public function test_struk_bisa_dibuka_staf(): void
    {
        $order = Order::where('channel', 'pos')->first();

        $this->actingAs($this->kasir())->get(route('struk.show', $order))->assertOk()->assertSee($order->code)->assertSee('Cetak struk');
        $this->actingAs($this->pelanggan())->get(route('struk.show', $order))->assertForbidden();
    }
}