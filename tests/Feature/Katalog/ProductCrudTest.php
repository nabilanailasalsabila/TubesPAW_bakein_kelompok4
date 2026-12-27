<?php

namespace Tests\Feature\Katalog;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

/** CRUD produk dan halaman katalog. Pemilik: Galih Irgy Fachridza */
class ProductCrudTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedBakeIn();
    }

    public function test_halaman_publik_katalog_tampil(): void
    {
        $product = Product::where('is_custom_design', true)->first();

        $this->get(route('home'))->assertOk()->assertSee('Rayakan momen');
        $this->get(route('katalog.index'))->assertOk()->assertSee($product->name);
        $this->get(route('katalog.index', ['q' => 'tidak-ada-kue-ini']))
            ->assertOk()
            ->assertSee('Kue tidak ditemukan');
        $this->get(route('katalog.show', $product))->assertOk()->assertSee('Pesan desain ini');
    }

    public function test_kasir_melihat_daftar_dan_form_produk(): void
    {
        $this->actingAs($this->kasir())->get(route('produk.index'))->assertOk();
        $this->actingAs($this->kasir())->get(route('produk.create'))->assertOk();
    }

    public function test_menambah_produk_dengan_foto(): void
    {
        $this->actingAs($this->admin())->post(route('produk.store'), [
            'category_id'      => 2,
            'name'             => 'Bolu Pandan Keju',
            'description'      => 'Bolu lembut',
            'price'            => 45000,
            'stock'            => 6,
            'image'            => UploadedFile::fake()->image('bolu.jpg', 600, 400),
            'is_custom_design' => 0,
            'is_active'        => 1,
        ])->assertRedirect(route('produk.index'));

        $product = Product::where('name', 'Bolu Pandan Keju')->firstOrFail();

        $this->assertSame('bolu-pandan-keju', $product->slug);
        $this->assertNotNull($product->image);
    }

    public function test_validasi_produk(): void
    {
        $this->actingAs($this->admin())->post(route('produk.store'), [
            'category_id' => 999,
            'name'        => 'ab',
            'price'       => 10,
            'stock'       => -1,
            'image'       => UploadedFile::fake()->create('virus.pdf', 100, 'application/pdf'),
        ])->assertSessionHasErrors(['category_id', 'name', 'price', 'stock', 'image']);
    }

    public function test_mengubah_dan_menghapus_produk(): void
    {
        $product = Product::where('is_custom_design', false)->first();

        $this->actingAs($this->admin())->put(route('produk.update', $product), [
            'category_id'      => $product->category_id,
            'name'             => $product->name,
            'price'            => 30000,
            'stock'            => 2,
            'is_custom_design' => 0,
            'is_active'        => 1,
        ])->assertRedirect(route('produk.index'));

        $this->assertSame(30000, $product->fresh()->price);

        $this->actingAs($this->admin())->delete(route('produk.destroy', $product))->assertRedirect();

        $this->assertSoftDeleted('products', ['id' => $product->id]);
    }

    public function test_pelanggan_tidak_bisa_mengelola_produk(): void
    {
        $this->actingAs($this->pelanggan())->get(route('produk.index'))->assertForbidden();
    }
}