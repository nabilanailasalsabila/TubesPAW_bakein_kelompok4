<?php

namespace Tests\Feature\Akun;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class RoleMiddlewareTest extends TestCase
{
    use RefreshDatabase;

    public function test_tamu_diarahkan_ke_halaman_masuk(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
    }

    public function test_pelanggan_ditolak_dari_dashboard(): void
    {
        $pelanggan = User::factory()->role('pelanggan')->create();

        $this->actingAs($pelanggan)->get(route('dashboard'))->assertForbidden();
    }

    public function test_kasir_ditolak_dari_menu_khusus_admin(): void
    {
        $kasir = User::factory()->role('kasir')->create();

        $this->actingAs($kasir)->get(route('pengguna.index'))->assertForbidden();
    }

    public function test_api_tanpa_token_mendapat_json_401(): void
    {
        $this->getJson('/api/v1/me')
            ->assertUnauthorized()
            ->assertJson(['message' => 'Silakan masuk terlebih dahulu.']);

        $this->get('/api/v1/users')
            ->assertUnauthorized()
            ->assertHeader('content-type', 'application/json');
    }

    public function test_api_role_salah_mendapat_json_403(): void
    {
        Sanctum::actingAs(User::factory()->role('pelanggan')->create());

        $this->getJson('/api/v1/users')->assertForbidden();
    }

    public function test_api_data_tidak_ditemukan_mendapat_json_404(): void
    {
        Sanctum::actingAs(User::factory()->role('admin')->create());

        $this->getJson('/api/v1/users/99999')
            ->assertNotFound()
            ->assertJson(['message' => 'Data tidak ditemukan.']);
    }
}