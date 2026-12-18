<?php
namespace Tests\Feature\Akun;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
/** Pemilik: Abiyyu Wahyu Adji */
class AuthTest extends TestCase
{
    use RefreshDatabase;
    public function test_halaman_masuk_dan_daftar_tampil(): void
    {
        $this->get(route('login'))->assertOk()->assertSee('autocomplete="current-password"', false);
        $this->get(route('register'))->assertOk()->assertSee('autocomplete="name"', false)->assertSee('autocomplete="new-password"', false);
    }
    public function test_pelanggan_bisa_mendaftar_dan_langsung_masuk(): void
    {
        $this->post(route('register.store'), [
            'name' => 'Sari Wulandari',
            'email' => 'sari@contoh.id',
            'phone' => '081234567890',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ])->assertRedirect();
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', ['email' => 'sari@contoh.id', 'role' => 'pelanggan']);
    }
    public function test_nama_lengkap_tidak_boleh_berupa_email(): void
    {
        $this->from(route('register'))->post(route('register.store'), [
            'name' => 'sari@contoh.id',
            'email' => 'sari@contoh.id',
            'phone' => '081234567890',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ])->assertSessionHasErrors('name');
        $this->assertGuest();
    }
     public function test_daftar_menolak_nomor_dan_password_lemah(): void
    {
        $this->post(route('register.store'), [
            'name' => 'Sari Wulandari',
            'email' => 'bukan-email',
            'phone' => '12345',
            'password' => 'pendek',
            'password_confirmation' => 'beda',
        ])->assertSessionHasErrors(['email', 'phone', 'password']);
    }
    public function test_admin_masuk_diarahkan_ke_dashboard(): void
    {
        $admin = User::factory()->role('admin')->create(['email' => 'a@bakein.id']);
        $this->post(route('login.store'), ['email' => 'a@bakein.id', 'password' => 'password123'])
            ->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($admin);
    }
    public function test_password_salah_ditolak(): void
    {
        User::factory()->create(['email' => 'b@contoh.id']);
        $this->post(route('login.store'), ['email' => 'b@contoh.id', 'password' => 'salah12345'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();
    }
    public function test_akun_nonaktif_tidak_bisa_masuk(): void
    {
        User::factory()->inactive()->create(['email' => 'c@contoh.id']);
        $this->post(route('login.store'), ['email' => 'c@contoh.id', 'password' => 'password123'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();
    }
    public function test_keluar(): void
    {
        $this->actingAs(User::factory()->create())->post(route('logout'))->assertRedirect();
        $this->assertGuest();
    }
    public function test_api_login_mengembalikan_token(): void
    {
        User::factory()->create(['email' => 'd@contoh.id']);
        $this->postJson('/api/v1/login', ['email' => 'd@contoh.id', 'password' => 'password123'])
            ->assertOk()
            ->assertJsonStructure(['token', 'data' => ['id', 'name', 'email', 'role']]);
    }
}