<?php

namespace Tests\Feature\Katalog;

use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** CRUD kategori. Pemilik: Galih Irgy Fachridza */
class KategoriCrudTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedBakeIn();
    }

    public function test_daftar_dan_form_kategori_tampil(): void
    {
        $this->actingAs($this->admin())->get(route('kategori.index'))->assertOk();
        $this->actingAs($this->kasir())->get(route('kategori.create'))->assertOk();
    }

    public function test_crud_kategori(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->post(route('kategori.store'), ['name' => 'Kue Kering'])
            ->assertRedirect(route('kategori.index'));

        $category = Category::where('name', 'Kue Kering')->firstOrFail();

        $this->actingAs($admin)
            ->put(route('kategori.update', $category), ['name' => 'Kue Kering Lebaran'])
            ->assertRedirect();

        $this->assertDatabaseHas('categories', ['id' => $category->id, 'name' => 'Kue Kering Lebaran']);

        $this->actingAs($admin)
            ->delete(route('kategori.destroy', $category))
            ->assertRedirect();

        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }

    public function test_validasi_nama_kategori(): void
    {
        $this->actingAs($this->admin())
            ->post(route('kategori.store'), ['name' => 'ab'])
            ->assertSessionHasErrors('name');

        $this->actingAs($this->admin())
            ->post(route('kategori.store'), ['name' => Category::first()->name])
            ->assertSessionHasErrors('name');
    }

    public function test_kategori_berisi_produk_tidak_bisa_dihapus(): void
    {
        $category = Category::has('products')->first();

        $this->actingAs($this->admin())
            ->delete(route('kategori.destroy', $category))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('categories', ['id' => $category->id]);
    }

    public function test_pelanggan_tidak_bisa_mengelola_kategori(): void
    {
        $this->actingAs($this->pelanggan())->get(route('kategori.index'))->assertForbidden();
    }
}