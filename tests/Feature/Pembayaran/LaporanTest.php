<?php

namespace Tests\Feature\Pembayaran;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Use case Membuat dan Mengekspor Laporan. Pemilik: Davina Farodisa */
class LaporanTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedBakeIn();
    }

    public function test_halaman_laporan_tampil(): void
    {
        $this->actingAs($this->admin())->get(route('laporan.index', ['from' => now()->subDays(7)->toDateString()]))
            ->assertOk()->assertSee('Total omzet')->assertSee('POS-');
    }

    public function test_validasi_rentang_tanggal(): void
    {
        $this->actingAs($this->admin())->get(route('laporan.index', ['from' => '2026-05-10', 'to' => '2026-05-01']))
            ->assertSessionHasErrors('to');
    }

    public function test_ekspor_csv(): void
    {
        $response = $this->actingAs($this->kasir())->get(route('laporan.export', ['from' => now()->subDays(7)->toDateString(), 'channel' => 'pos']));

        $response->assertOk()->assertHeader('content-type', 'text/csv; charset=UTF-8');
        $this->assertStringContainsString('attachment; filename=laporan-bakein-', $response->headers->get('content-disposition'));

        $csv = $response->streamedContent();
        $this->assertStringStartsWith("\xEF\xBB\xBF", $csv);
        $this->assertStringContainsString('Kode;Tanggal;Kanal', $csv);
        $this->assertStringContainsString('Kasir POS', $csv);
        $this->assertStringNotContainsString(';Online;', $csv);
    }

    public function test_pelanggan_tidak_bisa_membuka_laporan(): void
    {
        $this->actingAs($this->pelanggan())->get(route('laporan.export'))->assertForbidden();
    }
}
