<?php
namespace Tests\Feature\Akun;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;
/** CRUD pengguna dan API users. Pemilik: Abiyyu Wahyu Adji */
class UserCrudTest extends TestCase
{
    use RefreshDatabase;
    private User $admin;
    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->role('admin')->create();
    }
    public function test_daftar_dan_form_pengguna_tampil(): void
    {
        $this->actingAs($this->admin)->get(route('pengguna.index'))->assertOk()->assertSee($this->admin->name);
        $this->actingAs($this->admin)->get(route('pengguna.create'))->assertOk();
    }
    public function test_admin_menambah_kasir(): void
    {
        $this->actingAs($this->admin)->post(route('pengguna.store'), [
            'name' => 'Dewi Lestari',
            'email' => 'dewi@bakein.id',
            'phone' => '081311112222',
            'role' => 'kasir',
            'is_active' => 1,
            'password' => 'kasir12345',
            'password_confirmation' => 'kasir12345',
        ])->assertRedirect(route('pengguna.index'));
        $this->assertDatabaseHas('users', ['email' => 'dewi@bakein.id', 'role' => 'kasir']);
    }
    public function test_validasi_tambah_pengguna(): void
    {
        $this->actingAs($this->admin)->post(route('pengguna.store'), [
            'name' => '',
            'email' => $this->admin->email,
            'role' => 'superadmin',])->assertSessionHasErrors(['name', 'email', 'role', 'password']);
    }
    public function test_admin_mengubah_pengguna(): void
    {
        $user = User::factory()->create();
        $this->actingAs($this->admin)->put(route('pengguna.update', $user), [
            'name' => 'Nama Baru',
            'email' => $user->email,
            'phone' => '081299998888',
            'role' => 'kasir',
            'is_active' => 1,
        ])->assertRedirect(route('pengguna.index'));
        $this->assertDatabaseHas('users', ['id' => $user->id, 'name' => 'Nama Baru', 'role' => 'kasir']);
    }
    public function test_admin_tidak_bisa_menurunkan_peran_sendiri(): void
    {
        $this->actingAs($this->admin)->put(route('pengguna.update', $this->admin), [
            'name' => $this->admin->name,
            'email' => $this->admin->email,
            'role' => 'kasir',
            'is_active' => 1,
        ])->assertSessionHasErrors('role');
    }
    public function test_admin_menghapus_pengguna_tapi_bukan_dirinya(): void
    {
        $user = User::factory()->create();
        $this->actingAs($this->admin)->delete(route('pengguna.destroy', $user))->assertRedirect();
        $this->assertDatabaseMissing('users', ['id' => $user->id]);
        $this->actingAs($this->admin)->delete(route('pengguna.destroy', $this->admin));
        $this->assertDatabaseHas('users', ['id' => $this->admin->id]);
    }
    public function test_pelanggan_mengubah_profil(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->put(route('profil.update'), [
            'name' => 'Nadia Putri',
            'email' => $user->email,
            'phone' => '081277776666',
        ])->assertRedirect();
        $this->assertDatabaseHas('users', ['id' => $user->id, 'name' => 'Nadia Putri']);
    }
    public function test_api_users_index_dan_show(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($this->admin);
        $this->getJson('/api/v1/users')->assertOk()->assertJsonStructure(['data' => [['id', 'name', 'email', 'role']], 'meta']);
        $this->getJson('/api/v1/users/'.$user->id)->assertOk()->assertJsonPath('data.email', $user->email);$this->getJson('/api/v1/users/'.$user->id)->assertJsonMissingPath('data.password');
    }
}