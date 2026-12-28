<?php

namespace Tests\Feature\Pesanan;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

/** CRUD pesanan oleh pelanggan. Pemilik: Nabila Naila Salsabila */
class OrderCrudTest extends TestCase
{
    use OrderTestHelpers, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedBakeIn();
    }

    public function test_form_pesan_tampil_dengan_desain_terpilih(): void
    {
        $design = Product::where('is_custom_design', true)->first();

        $this->actingAs($this->pelanggan())->get(route('pesan.create', ['desain' => $design->slug]))
            ->assertOk()->assertSee('Buat kue versimu')->assertSee($design->name);
    }

    public function test_pelanggan_membuat_pesanan_dengan_harga_otomatis(): void
    {
        $user = $this->pelanggan();
        $payload = $this->orderPayload(['reference_image' => UploadedFile::fake()->image('ref.jpg')]);

        $this->actingAs($user)->post(route('pesan.store'), $payload)->assertRedirect();

        $order = Order::where('user_id', $user->id)->latest('id')->first();
        $this->assertSame('menunggu_pembayaran', $order->status);
        $this->assertSame(450000 + 15000, $order->total);
        $this->assertStringStartsWith('BKI-', $order->code);
        $this->assertNotNull($order->items->first()->reference_image);
        $this->assertDatabaseHas('status_logs', ['order_id' => $order->id, 'to_status' => 'menunggu_pembayaran']);
    }

    public function test_validasi_pesanan(): void
    {
        $this->actingAs($this->pelanggan())->post(route('pesan.store'), $this->orderPayload([
            'customer_name' => 'nadia@contoh.id',
            'customer_phone' => '1234',
            'flavor_id' => '',
            'cake_size_id' => 999,
            'cake_text' => str_repeat('a', 41),
            'pickup_date' => now()->toDateString(),
            'pickup_time' => '23:00',
        ]))->assertSessionHasErrors(['customer_name', 'customer_phone', 'flavor_id', 'cake_size_id', 'cake_text', 'pickup_date', 'pickup_time']);
    }

    public function test_riwayat_dan_detail_pesanan(): void
    {
        $user = $this->pelanggan();
        $order = $this->createOrderFor($user);

        $this->actingAs($user)->get(route('pesanan.index'))->assertOk()->assertSee($order->code);
        $this->actingAs($user)->get(route('pesanan.show', $order))->assertOk()->assertSee('Status pesanan');
    }

    public function test_mengubah_pesanan_sebelum_bayar(): void
    {
        $user = $this->pelanggan();
        $order = $this->createOrderFor($user);

        $this->actingAs($user)->get(route('pesanan.edit', $order))->assertOk();
        $this->actingAs($user)->put(route('pesanan.update', $order), $this->orderPayload(['cake_text' => 'Happy Graduation']))
            ->assertRedirect(route('pesanan.show', $order));
        $this->assertSame('Happy Graduation', $order->items()->first()->cake_text);
    }

    public function test_pesanan_yang_sudah_dibayar_tidak_bisa_diubah(): void
    {
        $user = $this->pelanggan();
        $order = $this->createOrderFor($user, 'disetujui');

        $this->actingAs($user)->put(route('pesanan.update', $order), $this->orderPayload())->assertForbidden();
        $this->actingAs($user)->patch(route('pesanan.cancel', $order))->assertSessionHas('error');
        $this->assertSame('disetujui', $order->fresh()->status);
    }

    public function test_membatalkan_pesanan(): void
    {
        $user = $this->pelanggan();
        $order = $this->createOrderFor($user);

        $this->actingAs($user)->patch(route('pesanan.cancel', $order))->assertRedirect(route('pesanan.index'));
        $this->assertSame('dibatalkan', $order->fresh()->status);
    }
}