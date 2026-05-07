<?php

namespace Tests\Unit\Services;

use Tests\TestCase;
use App\Models\Barang;
use App\Models\StokMasuk;
use App\Services\StokService;
use App\Services\LabelingService;
use Illuminate\Foundation\Testing\RefreshDatabase;

/**
 * This test defines the expected behavior of the FEFO (First Expired, First Out) 
 * logic implemented in StokService.
 */
class FEFOTest extends TestCase
{
    use RefreshDatabase;

    public function test_fefo_logic_deducts_from_earliest_expiry()
    {
        $barang = Barang::factory()->create();
        
        $batch1 = StokMasuk::factory()->create([
            'barang_id' => $barang->id,
            'bobot_tersisa' => 100.00,
            'tanggal_kadaluarsa' => '2026-05-01',
        ]);

        $batch2 = StokMasuk::factory()->create([
            'barang_id' => $barang->id,
            'bobot_tersisa' => 100.00,
            'tanggal_kadaluarsa' => '2026-04-01', // Earlier expiry
        ]);

        $service = app(StokService::class);
        $service->handleKeluar([
            'barang_id' => $barang->id,
            'bobot_keluar' => 150
        ]);

        $batch2->refresh();
        $batch1->refresh();

        $this->assertEquals(0, $batch2->bobot_tersisa, 'Earlier expiry should be exhausted first');
        $this->assertEquals(50.00, $batch1->bobot_tersisa, 'Later expiry should be deducted second');
    }

    public function test_get_current_stock_returns_correct_sum()
    {
        $barang = Barang::factory()->create();
        
        StokMasuk::factory()->create([
            'barang_id' => $barang->id,
            'bobot_tersisa' => 100.00,
        ]);

        StokMasuk::factory()->create([
            'barang_id' => $barang->id,
            'bobot_tersisa' => 250.00,
        ]);

        $service = app(StokService::class);
        $this->assertEquals(350.00, $service->getCurrentStock($barang->id));
    }
}
