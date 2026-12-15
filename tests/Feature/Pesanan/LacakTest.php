<?php

namespace Tests\Feature\Pesanan;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Halaman publik lacak pesanan. Pemilik: Nabila Naila Salsabila */
class LacakTest extends TestCase
{
    use OrderTestHelpers, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedBakeIn();
    }

    public function test_halaman_lacak_tampil_tanpa_login(): void
    {
        $this->get(route('lacak.index'))->assertOk()->assertSee('Sudah sampai mana kuemu?');
    }

    public function test_lacak_dengan_kode_dan_nomor_yang_cocok(): void
    {
        $order = $this->createOrderFor($this->pelanggan());
        auth()->logout();

        $this->get(route('lacak.search', ['code' => strtolower($order->code), 'phone' => '+6281234567890']))
            ->assertOk()->assertSee($order->code)->assertSee('Menunggu Pembayaran');
    }

    public function test_nomor_salah_tidak_menampilkan_pesanan(): void
    {
        $order = $this->createOrderFor($this->pelanggan());
        auth()->logout();

        $this->get(route('lacak.search', ['code' => $order->code, 'phone' => '089999999999']))
            ->assertOk()->assertSee('Pesanan tidak ditemukan')->assertDontSee('Nadia Putri');
    }

    public function test_validasi_format_kode(): void
    {
        $this->get(route('lacak.search', ['code' => '!!', 'phone' => '']))->assertSessionHasErrors(['code', 'phone']);
    }
}
