<?php

namespace Tests\Feature\Katalog;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** API GET produk dan kategori. Pemilik: Galih Irgy Fachridza */
class KatalogApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedBakeIn();
    }

    public function test_api_daftar_produk(): void
    {
        $this->getJson('/api/v1/products')
            ->assertOk()
            ->assertJsonStructure(['data' => [['id', 'name', 'slug', 'price', 'stock', 'category']]]);
    }

    public function test_api_detail_produk_berdasarkan_slug(): void
    {
        $product = Product::first();

        $this->getJson('/api/v1/products/'.$product->slug)
            ->assertOk()
            ->assertJsonPath('data.name', $product->name);
    }

    public function test_api_kategori(): void
    {
        $category = Category::first();

        $this->getJson('/api/v1/categories')
            ->assertOk()
            ->assertJsonCount(Category::count(), 'data');

        $this->getJson('/api/v1/categories/'.$category->id)
            ->assertOk()
            ->assertJsonPath('data.name', $category->name);

        $this->getJson('/api/v1/categories/9999')->assertNotFound();
    }
}