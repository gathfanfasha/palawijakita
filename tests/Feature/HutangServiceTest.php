<?php

namespace Tests\Feature;

use App\Models\Hutang;
use App\Models\StokMasuk;
use App\Models\Barang;
use App\Models\Petani;
use App\Services\HutangService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HutangServiceTest extends TestCase
{
    use RefreshDatabase;

    protected $hutangService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->hutangService = app(HutangService::class);
    }

    public function test_handle_pembayaran_updates_hutang_correctly()
    {
        $barang = Barang::factory()->create();
        $petani = Petani::factory()->create();
        $stokMasuk = StokMasuk::factory()->create([
            'barang_id' => $barang->id,
            'petani_id' => $petani->id,
            'status_bayar' => 'hutang'
        ]);

        $hutang = Hutang::create([
            'stok_masuk_id' => $stokMasuk->id,
            'total_tagihan' => 1000000,
            'sisa_tagihan' => 1000000,
            'status' => 'belum_lunas'
        ]);

        $data = [
            'hutang_id' => $hutang->id,
            'tgl_bayar' => now()->format('Y-m-d'),
            'nominal' => 400000
        ];

        $pembayaran = $this->hutangService->handlePembayaran($data);

        $this->assertDatabaseHas('pembayarans', [
            'hutang_id' => $hutang->id,
            'nominal' => 400000
        ]);

        $hutang->refresh();
        $this->assertEquals(600000, $hutang->sisa_tagihan);
        $this->assertEquals('waiting_confirmation', $hutang->status);
    }

    public function test_handle_pembayaran_marks_as_waiting_confirmation_when_fully_paid()
    {
        $barang = Barang::factory()->create();
        $petani = Petani::factory()->create();
        $stokMasuk = StokMasuk::factory()->create([
            'barang_id' => $barang->id,
            'petani_id' => $petani->id,
            'status_bayar' => 'hutang'
        ]);

        $hutang = Hutang::create([
            'stok_masuk_id' => $stokMasuk->id,
            'total_tagihan' => 1000000,
            'sisa_tagihan' => 1000000,
            'status' => 'belum_lunas'
        ]);

        $data = [
            'hutang_id' => $hutang->id,
            'tgl_bayar' => now()->format('Y-m-d'),
            'nominal' => 1000000
        ];

        $this->hutangService->handlePembayaran($data);

        $hutang->refresh();
        $this->assertEquals(0, $hutang->sisa_tagihan);
        $this->assertEquals('waiting_confirmation', $hutang->status);
    }

    public function test_get_debt_summary()
    {
        $barang = Barang::factory()->create();
        $petani = Petani::factory()->create();
        
        Hutang::create([
            'stok_masuk_id' => StokMasuk::factory()->create(['barang_id' => $barang->id, 'petani_id' => $petani->id])->id,
            'total_tagihan' => 1000000,
            'sisa_tagihan' => 1000000,
            'status' => 'belum_lunas'
        ]);

        Hutang::create([
            'stok_masuk_id' => StokMasuk::factory()->create(['barang_id' => $barang->id, 'petani_id' => $petani->id])->id,
            'total_tagihan' => 500000,
            'sisa_tagihan' => 500000,
            'status' => 'belum_lunas'
        ]);

        $summary = $this->hutangService->getDebtSummary();

        $this->assertEquals(1500000, $summary['total_hutang']);
        $this->assertEquals(2, $summary['jumlah_transaksi_aktif']);
    }
}
