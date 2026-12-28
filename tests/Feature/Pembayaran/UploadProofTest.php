<?php

namespace Tests\Feature\Pembayaran;

use App\Models\PaymentMethod;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\Feature\Pesanan\OrderTestHelpers;
use Tests\TestCase;

/** Use case Membayar Pesanan. Pemilik: Davina Farodisa */
class UploadProofTest extends TestCase
{
    use OrderTestHelpers, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedBakeIn();
    }

    public function test_halaman_bayar_menampilkan_gambar_qris(): void
    {
        $user = $this->pelanggan();
        $order = $this->createOrderFor($user);
        $qris = PaymentMethod::where('type', 'qris')->first();

        $this->actingAs($user)->get(route('pembayaran.create', $order))
            ->assertOk()
            ->assertSee($qris->qrisUrl(), false)
            ->assertSee('Pindai kode QRIS ini')
            ->assertSee('5270824891');
    }

    public function test_unggah_bukti_mengubah_status_menjadi_menunggu_verifikasi(): void
    {
        $user = $this->pelanggan();
        $order = $this->createOrderFor($user);

        $this->actingAs($user)->post(route('pembayaran.store', $order), [
            'payment_method_id' => PaymentMethod::where('type', 'qris')->first()->id,
            'proof_image' => UploadedFile::fake()->image('bukti.png'),
        ])->assertRedirect(route('pesanan.show', $order));

        $order->refresh();
        $this->assertSame('menunggu_verifikasi', $order->status);
        $this->assertSame('menunggu', $order->latestPayment->status);
        $this->assertSame($order->total, $order->latestPayment->amount);
    }

    public function test_validasi_bukti_bayar(): void
    {
        $user = $this->pelanggan();
        $order = $this->createOrderFor($user);

        $this->actingAs($user)->post(route('pembayaran.store', $order), [
            'payment_method_id' => PaymentMethod::where('type', 'tunai')->first()->id,
            'proof_image' => UploadedFile::fake()->create('bukti.pdf', 3000, 'application/pdf'),
        ])->assertSessionHasErrors(['payment_method_id', 'proof_image']);
    }

    public function test_tidak_bisa_bayar_dua_kali(): void
    {
        $user = $this->pelanggan();
        $order = $this->createOrderFor($user, 'menunggu_verifikasi');

        $this->actingAs($user)->get(route('pembayaran.create', $order))->assertRedirect(route('pesanan.show', $order));
        $this->actingAs($user)->post(route('pembayaran.store', $order), [
            'payment_method_id' => PaymentMethod::where('type', 'qris')->first()->id,
            'proof_image' => UploadedFile::fake()->image('bukti.png'),
        ])->assertForbidden();
    }

    public function test_bayar_dan_struk_pesanan_orang_lain_403(): void
    {
        $orderB = $this->createOrderFor($this->pelanggan('amanda@contoh.id'));
        $userA = $this->pelanggan('nadia@contoh.id');

        $this->actingAs($userA)->get(route('pembayaran.create', $orderB))->assertForbidden();
        $this->actingAs($userA)->post(route('pembayaran.store', $orderB), [
            'payment_method_id' => PaymentMethod::where('type', 'qris')->first()->id,
            'proof_image' => UploadedFile::fake()->image('bukti.png'),
        ])->assertForbidden();

        $orderB->update(['status' => 'disetujui']);
        $this->actingAs($userA)->get(route('struk.show', $orderB))->assertForbidden();
        $this->actingAs($this->pelanggan('amanda@contoh.id'))->get(route('struk.show', $orderB))->assertOk();
    }
}