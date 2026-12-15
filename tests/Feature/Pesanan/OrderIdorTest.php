<?php

namespace Tests\Feature\Pesanan;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

/** Pelanggan A tidak boleh membuka data pelanggan B. Pemilik: Nabila Naila Salsabila */
class OrderIdorTest extends TestCase
{
    use OrderTestHelpers, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedBakeIn();
    }

    public function test_web_detail_ubah_dan_batal_milik_orang_lain_403(): void
    {
        $orderB = $this->createOrderFor($this->pelanggan('amanda@contoh.id'));
        $userA = $this->pelanggan('nadia@contoh.id');

        $this->actingAs($userA)->get(route('pesanan.show', $orderB))->assertForbidden();
        $this->actingAs($userA)->get(route('pesanan.edit', $orderB))->assertForbidden();
        $this->actingAs($userA)->put(route('pesanan.update', $orderB), $this->orderPayload())->assertForbidden();
        $this->actingAs($userA)->patch(route('pesanan.cancel', $orderB))->assertForbidden();
    }

    public function test_api_pesanan_milik_orang_lain_403(): void
    {
        $orderB = $this->createOrderFor($this->pelanggan('amanda@contoh.id'));
        Sanctum::actingAs($this->pelanggan('nadia@contoh.id'));

        $this->getJson('/api/v1/orders/'.$orderB->code)->assertForbidden()->assertJsonStructure(['message']);
        $this->getJson('/api/v1/orders/'.$orderB->code.'/status-logs')->assertForbidden();

        $codes = collect($this->getJson('/api/v1/orders')->assertOk()->json('data'))->pluck('code');
        $this->assertNotContains($orderB->code, $codes);
    }

    public function test_api_pemilik_dan_staf_bisa_melihat(): void
    {
        $owner = $this->pelanggan('amanda@contoh.id');
        $order = $this->createOrderFor($owner);

        Sanctum::actingAs($owner);
        $this->getJson('/api/v1/orders/'.$order->code)->assertOk()->assertJsonPath('data.code', $order->code);

        Sanctum::actingAs($this->kasir());
        $this->getJson('/api/v1/orders/'.$order->code.'/status-logs')->assertOk()->assertJsonStructure(['data' => [['to_status', 'to_label', 'created_at']]]);
    }
}