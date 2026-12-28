<?php

namespace Tests\Feature\Pembayaran;

use App\Models\PaymentMethod;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

/** CRUD metode pembayaran dan API. Pemilik: Davina Farodisa */
class PaymentMethodCrudTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedBakeIn();
    }

    public function test_daftar_dan_form_metode_tampil(): void
    {
        $this->actingAs($this->admin())->get(route('metode-bayar.index'))->assertOk()->assertSee('QRIS Bake In');
        $this->actingAs($this->admin())->get(route('metode-bayar.create'))->assertOk();
    }

    public function test_menambah_metode_transfer(): void
    {
        $this->actingAs($this->admin())->post(route('metode-bayar.store'), [
            'name' => 'Transfer BRI',
            'type' => 'transfer',
            'bank_name' => 'BRI',
            'account_number' => '0123 4567 8901',
            'account_name' => 'Bake In Purwokerto',
            'for_online' => 1,
            'is_active' => 1,
        ])->assertRedirect(route('metode-bayar.index'));

        $this->assertDatabaseHas('payment_methods', ['name' => 'Transfer BRI', 'account_number' => '012345678901']);
    }

    public function test_transfer_wajib_rekening_dan_qris_wajib_gambar(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post(route('metode-bayar.store'), ['name' => 'Transfer BNI', 'type' => 'transfer', 'for_online' => 1])
            ->assertSessionHasErrors(['bank_name', 'account_number', 'account_name']);
        $this->actingAs($admin)->post(route('metode-bayar.store'), ['name' => 'QRIS Kedua', 'type' => 'qris', 'for_online' => 1])
            ->assertSessionHasErrors('qris_image');
        $this->actingAs($admin)->post(route('metode-bayar.store'), ['name' => 'Tunai Online', 'type' => 'tunai', 'for_online' => 1])
            ->assertSessionHasErrors('for_online');
    }

    public function test_menambah_qris_dengan_gambar_lalu_mengubah(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post(route('metode-bayar.store'), [
            'name' => 'QRIS Cabang',
            'type' => 'qris',
            'qris_image' => UploadedFile::fake()->image('qris.png', 400, 400),
            'for_online' => 1,
            'for_pos' => 1,
            'is_active' => 1,
        ])->assertRedirect();

        $method = PaymentMethod::where('name', 'QRIS Cabang')->firstOrFail();
        $this->assertNotNull($method->qris_image);

        $this->actingAs($admin)->put(route('metode-bayar.update', $method), [
            'name' => 'QRIS Cabang Baru', 'type' => 'qris', 'for_pos' => 1, 'is_active' => 0,
        ])->assertRedirect(route('metode-bayar.index'));
        $this->assertFalse($method->fresh()->is_active);
    }

    public function test_metode_yang_sudah_dipakai_tidak_bisa_dihapus(): void
    {
        $used = PaymentMethod::has('payments')->first();
        $this->actingAs($this->admin())->delete(route('metode-bayar.destroy', $used))->assertSessionHas('error');
        $this->assertDatabaseHas('payment_methods', ['id' => $used->id]);

        $unused = PaymentMethod::create(['name' => 'Kosong', 'type' => 'debit', 'for_pos' => true, 'is_active' => true]);
        $this->actingAs($this->admin())->delete(route('metode-bayar.destroy', $unused))->assertRedirect();
        $this->assertDatabaseMissing('payment_methods', ['id' => $unused->id]);
    }

    public function test_api_metode_dan_pembayaran(): void
    {
        $qris = PaymentMethod::where('type', 'qris')->first();

        $this->getJson('/api/v1/payment-methods?for=online')->assertOk()->assertJsonStructure(['data' => [['id', 'name', 'type', 'qris_image_url']]]);
        $this->getJson('/api/v1/payment-methods/'.$qris->id)->assertOk()->assertJsonPath('data.type', 'qris');

        Sanctum::actingAs($this->admin());
        $first = $this->getJson('/api/v1/payments')->assertOk()->json('data.0.id');
        $this->getJson('/api/v1/payments/'.$first)->assertOk()->assertJsonStructure(['data' => ['id', 'order_code', 'amount', 'status']]);
    }

    public function test_api_pembayaran_pelanggan_lain_403(): void
    {
        $payment = \App\Models\Payment::whereHas('order', fn ($q) => $q->where('channel', 'pos'))->first();

        Sanctum::actingAs($this->pelanggan());
        $this->getJson('/api/v1/payments/'.$payment->id)->assertForbidden();
    }
}