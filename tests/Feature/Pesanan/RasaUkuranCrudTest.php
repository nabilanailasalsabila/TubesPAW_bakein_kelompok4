<?php

namespace Tests\Feature\Pesanan;

use App\Models\CakeSize;
use App\Models\Flavor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** CRUD rasa dan ukuran custom cake. Pemilik: Nabila Naila Salsabila */
class RasaUkuranCrudTest extends TestCase
{
    use OrderTestHelpers, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedBakeIn();
    }

    public function test_daftar_dan_form_tampil(): void
    {
        foreach (['rasa', 'ukuran'] as $menu) {
            $this->actingAs($this->admin())->get(route($menu.'.index'))->assertOk();
            $this->actingAs($this->kasir())->get(route($menu.'.create'))->assertOk();
        }
    }

    public function test_crud_rasa_dengan_validasi_warna(): void
    {
        $admin = $this->admin();
        $this->actingAs($admin)->post(route('rasa.store'), ['name' => 'Matcha', 'extra_price' => 20000, 'color' => 'hijau'])
            ->assertSessionHasErrors('color');

        $this->actingAs($admin)->post(route('rasa.store'), ['name' => 'Matcha', 'extra_price' => 20000, 'color' => '#6b8e23', 'is_active' => 1])
            ->assertRedirect(route('rasa.index'));
        $flavor = Flavor::where('name', 'Matcha')->firstOrFail();

        $this->actingAs($admin)->put(route('rasa.update', $flavor), ['name' => 'Matcha Latte', 'extra_price' => 25000, 'color' => '#6b8e23', 'is_active' => 1])
            ->assertRedirect(route('rasa.index'));
        $this->assertSame(25000, $flavor->fresh()->extra_price);

        $this->actingAs($admin)->delete(route('rasa.destroy', $flavor))->assertRedirect();
        $this->assertDatabaseMissing('flavors', ['id' => $flavor->id]);
    }

    public function test_crud_ukuran_dan_tolak_diameter_ganda(): void
    {
        $admin = $this->admin();
        $this->actingAs($admin)->post(route('ukuran.store'), ['diameter_cm' => 24, 'portions' => 20, 'price' => 650000, 'is_active' => 1])
            ->assertRedirect(route('ukuran.index'));
        $this->actingAs($admin)->post(route('ukuran.store'), ['diameter_cm' => 24, 'portions' => 20, 'price' => 650000])
            ->assertSessionHasErrors('diameter_cm');

        $size = CakeSize::where('diameter_cm', 24)->firstOrFail();
        $this->actingAs($admin)->put(route('ukuran.update', $size), ['diameter_cm' => 24, 'portions' => 22, 'price' => 700000, 'is_active' => 1])
            ->assertRedirect(route('ukuran.index'));
        $this->assertSame(22, $size->fresh()->portions);

        $this->actingAs($admin)->delete(route('ukuran.destroy', $size))->assertRedirect();
        $this->assertDatabaseMissing('cake_sizes', ['id' => $size->id]);
    }

    public function test_rasa_dan_ukuran_yang_dipakai_pesanan_tidak_bisa_dihapus(): void
    {
        $order = $this->createOrderFor($this->pelanggan());
        $item = $order->items()->first();

        $this->actingAs($this->admin())->delete(route('rasa.destroy', $item->flavor_id))->assertSessionHas('error');
        $this->actingAs($this->admin())->delete(route('ukuran.destroy', $item->cake_size_id))->assertSessionHas('error');
        $this->assertDatabaseHas('flavors', ['id' => $item->flavor_id]);
    }

    public function test_pelanggan_tidak_bisa_mengelola_rasa(): void
    {
        $this->actingAs($this->pelanggan())->get(route('rasa.index'))->assertForbidden();
    }
}