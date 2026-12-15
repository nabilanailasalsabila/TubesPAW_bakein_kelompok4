<?php

namespace Tests\Feature\Pesanan;

use App\Models\PaymentMethod;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Approve, tolak, dan alur produksi. Pemilik: Nabila Naila Salsabila */
class ApprovalTest extends TestCase
{
    use OrderTestHelpers, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedBakeIn();
    }

    private function paidOrder()
    {
        $user = $this->pelanggan();
        $order = $this->createOrderFor($user);
        // Simulasi bukti bayar langsung lewat model agar modul ini tidak bergantung pada Modul Pembayaran.
        $method = PaymentMethod::firstOrCreate(['name' => 'Transfer Uji'], ['type' => 'transfer', 'for_online' => true, 'is_active' => true]);
        $order->payments()->create(['payment_method_id' => $method->id, 'amount' => $order->total, 'status' => 'menunggu']);
        $order->changeStatus('menunggu_verifikasi', $user, 'Bukti pembayaran diunggah.');

        return $order->fresh();
    }

    public function test_daftar_dan_detail_pesanan_admin_tampil(): void
    {
        $order = $this->paidOrder();

        $this->actingAs($this->kasir())->get(route('admin.pesanan.index'))->assertOk()->assertSee($order->code);
        $this->actingAs($this->kasir())->get(route('admin.pesanan.show', $order))->assertOk()->assertSee('Setujui pesanan');
    }

    public function test_kasir_menyetujui_pesanan(): void
    {
        $order = $this->paidOrder();

        $this->actingAs($this->kasir())->patch(route('admin.pesanan.approve', $order))->assertRedirect();

        $order->refresh();
        $this->assertSame('disetujui', $order->status);
        $this->assertSame('terverifikasi', $order->latestPayment->status);
        $this->assertSame($this->kasir()->id, $order->latestPayment->verified_by);
    }

    public function test_menolak_wajib_alasan_dan_mengembalikan_status(): void
    {
        $order = $this->paidOrder();

        $this->actingAs($this->admin())->patch(route('admin.pesanan.reject', $order), ['note' => ''])->assertSessionHasErrors('note');
        $this->actingAs($this->admin())->patch(route('admin.pesanan.reject', $order), ['note' => 'Nominal kurang Rp20.000'])->assertRedirect();

        $order->refresh();
        $this->assertSame('menunggu_pembayaran', $order->status);
        $this->assertSame('ditolak', $order->latestPayment->status);
    }

    public function test_tidak_bisa_menyetujui_pesanan_yang_belum_dibayar(): void
    {
        $order = $this->createOrderFor($this->pelanggan());

        $this->actingAs($this->admin())->patch(route('admin.pesanan.approve', $order))->assertForbidden();
    }

    public function test_alur_produksi_berurutan(): void
    {
        $order = $this->paidOrder();
        $kasir = $this->kasir();
        $this->actingAs($kasir)->patch(route('admin.pesanan.approve', $order));

        $this->actingAs($kasir)->get(route('produksi.index'))->assertOk()->assertSee($order->code);
        $this->actingAs($kasir)->patch(route('produksi.update', $order), ['status' => 'selesai'])->assertSessionHasErrors('status');

        foreach (['diproses', 'siap_diambil', 'selesai'] as $next) {
            $this->actingAs($kasir)->patch(route('produksi.update', $order), ['status' => $next])->assertSessionHasNoErrors();
            $this->assertSame($next, $order->fresh()->status);
        }
        $this->assertSame(6, $order->statusLogs()->count());
    }

    public function test_hanya_admin_yang_bisa_menghapus_pesanan(): void
    {
        $order = $this->createOrderFor($this->pelanggan());

        $this->actingAs($this->kasir())->delete(route('admin.pesanan.destroy', $order))->assertForbidden();
        $this->actingAs($this->admin())->delete(route('admin.pesanan.destroy', $order))->assertRedirect();
        $this->assertSoftDeleted('orders', ['id' => $order->id]);
    }
}