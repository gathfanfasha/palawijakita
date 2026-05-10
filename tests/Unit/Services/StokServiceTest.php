<?php

namespace Tests\Unit\Services;

use App\Models\Barang;
use App\Models\Petani;
use App\Models\User;
use App\Models\StokMasuk;
use App\Models\Hutang;
use App\Services\StokService;
use App\Services\LabelingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

class StokServiceTest extends TestCase
{
    use RefreshDatabase;

    protected $stokService;
    protected $admin;
    protected $petani;
    protected $barang;

    protected function setUp(): void
    {
        parent::setUp();
        $this->stokService = new StokService(new LabelingService());
        
        $this->admin = User::factory()->create(['role' => 'admin_gudang']);
        $this->be($this->admin);

        $this->petani = Petani::factory()->create();
        $this->barang = Barang::factory()->create(['masa_simpan_hari' => 30]);
    }

    public function testHandleMasukValid()
    {
        $data = [
            'barang_id' => $this->barang->id,
            'petani_id' => $this->petani->id,
            'qty_awal' => 10,
            'bobot_awal' => 100,
            'status_bayar' => 'lunas',
            'total_bayar' => 1000000,
            'tgl_masuk' => now()->format('Y-m-d H:i:s'),
        ];

        $stokMasuk = $this->stokService->handleMasuk($data);

        $this->assertDatabaseHas('stok_masuks', [
            'id' => $stokMasuk->id,
            'no_label' => '1',
            'bobot_tersisa' => 100,
        ]);
    }

    public function testHandleMasukHutang()
    {
        $data = [
            'barang_id' => $this->barang->id,
            'petani_id' => $this->petani->id,
            'qty_awal' => 10,
            'bobot_awal' => 100,
            'status_bayar' => 'hutang',
            'total_tagihan' => 1000000,
        ];

        $stokMasuk = $this->stokService->handleMasuk($data);

        $this->assertDatabaseHas('hutangs', [
            'stok_masuk_id' => $stokMasuk->id,
            'status' => 'belum_lunas',
            'total_tagihan' => 1000000,
        ]);
    }

    public function testHandleKeluarFIFO()
    {
        // Batch 1: Expires in 10 days
        StokMasuk::factory()->create([
            'barang_id' => $this->barang->id,
            'no_label' => '1',
            'bobot_tersisa' => 50,
            'tanggal_kadaluarsa' => now()->addDays(10),
        ]);

        // Batch 2: Expires in 5 days (Should be picked first)
        StokMasuk::factory()->create([
            'barang_id' => $this->barang->id,
            'no_label' => '2',
            'bobot_tersisa' => 50,
            'tanggal_kadaluarsa' => now()->addDays(5),
        ]);

        $data = [
            'barang_id' => $this->barang->id,
            'bobot_keluar' => 30,
            'total_harga' => 300000,
        ];

        $result = $this->stokService->handleKeluar($data);

        $this->assertCount(1, $result['instructions']);
        $this->assertEquals('2', $result['instructions'][0]['no_label']);
        $this->assertEquals(30, $result['instructions'][0]['bobot_diambil']);
        
        $this->assertDatabaseHas('stok_masuks', [
            'no_label' => '2',
            'bobot_tersisa' => 20,
        ]);
    }

    public function testHandleKeluarPartial()
    {
        // Batch 1: 50kg, expires in 5 days
        StokMasuk::factory()->create([
            'barang_id' => $this->barang->id,
            'no_label' => '1',
            'bobot_tersisa' => 50,
            'tanggal_kadaluarsa' => now()->addDays(5),
        ]);

        // Batch 2: 50kg, expires in 10 days
        StokMasuk::factory()->create([
            'barang_id' => $this->barang->id,
            'no_label' => '2',
            'bobot_tersisa' => 50,
            'tanggal_kadaluarsa' => now()->addDays(10),
        ]);

        $data = [
            'barang_id' => $this->barang->id,
            'bobot_keluar' => 80,
            'total_harga' => 800000,
        ];

        $result = $this->stokService->handleKeluar($data);

        $this->assertCount(2, $result['instructions']);
        $this->assertEquals('1', $result['instructions'][0]['no_label']);
        $this->assertEquals(50, $result['instructions'][0]['bobot_diambil']);
        $this->assertEquals('2', $result['instructions'][1]['no_label']);
        $this->assertEquals(30, $result['instructions'][1]['bobot_diambil']);
        
        $this->assertDatabaseHas('stok_masuks', ['no_label' => '1', 'bobot_tersisa' => 0]);
        $this->assertDatabaseHas('stok_masuks', ['no_label' => '2', 'bobot_tersisa' => 20]);
    }

    public function testAdjustStock()
    {
        $batch = StokMasuk::factory()->create([
            'bobot_tersisa' => 100,
        ]);

        $this->stokService->adjustStock($batch, 95, 'Penyusutan 5kg');

        $this->assertDatabaseHas('stok_masuks', [
            'id' => $batch->id,
            'bobot_tersisa' => 95,
        ]);

        $this->assertDatabaseHas('stok_adjustments', [
            'stok_masuk_id' => $batch->id,
            'old_weight' => 100,
            'new_weight' => 95,
            'adjustment_type' => 'penyusutan',
        ]);
    }
}
