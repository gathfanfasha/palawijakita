<?php

namespace Tests\Feature;

use App\Models\Barang;
use App\Models\Petani;
use App\Models\StokMasuk;
use App\Models\User;
use App\Models\StokAdjustment;
use App\Services\StokService;
use App\Services\LabelingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OpnameTest extends TestCase
{
    use RefreshDatabase;

    protected $stokService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->stokService = new StokService(new LabelingService());
    }

    public function test_it_can_adjust_stock_weight()
    {
        // Arrange
        $admin = User::factory()->create();
        $this->actingAs($admin);

        $barang = Barang::factory()->create();
        $petani = Petani::factory()->create();
        
        $stokMasuk = StokMasuk::create([
            'barang_id' => $barang->id,
            'petani_id' => $petani->id,
            'no_label' => '1',
            'qty_awal' => 10,
            'qty_sisa' => 10,
            'bobot_tersisa' => 100.00,
            'tgl_masuk' => now(),
            'tanggal_kadaluarsa' => now()->addDays(30),
            'status_bayar' => 'lunas',
        ]);

        $newWeight = 95.50;
        $note = 'Penyusutan alami';

        // Act
        $adjustment = $this->stokService->adjustStock($stokMasuk, $newWeight, $note);

        // Assert
        $this->assertInstanceOf(StokAdjustment::class, $adjustment);
        $this->assertEquals(100.00, $adjustment->old_weight);
        $this->assertEquals(95.50, $adjustment->new_weight);
        $this->assertEquals('penyusutan', $adjustment->adjustment_type);
        $this->assertEquals($note, $adjustment->note);
        $this->assertEquals($admin->id, $adjustment->admin_id);

        $stokMasuk->refresh();
        $this->assertEquals(95.50, $stokMasuk->bobot_tersisa);
        $this->assertEquals(10, $stokMasuk->qty_sisa);
    }

    public function test_it_sets_qty_sisa_to_zero_when_weight_is_zero()
    {
        // Arrange
        $admin = User::factory()->create();
        $this->actingAs($admin);

        $barang = Barang::factory()->create();
        $petani = Petani::factory()->create();
        
        $stokMasuk = StokMasuk::create([
            'barang_id' => $barang->id,
            'petani_id' => $petani->id,
            'no_label' => '1',
            'qty_awal' => 10,
            'qty_sisa' => 10,
            'bobot_tersisa' => 100.00,
            'tgl_masuk' => now(),
            'tanggal_kadaluarsa' => now()->addDays(30),
            'status_bayar' => 'lunas',
        ]);

        // Act
        $this->stokService->adjustStock($stokMasuk, 0);

        // Assert
        $stokMasuk->refresh();
        $this->assertEquals(0, $stokMasuk->bobot_tersisa);
        $this->assertEquals(0, $stokMasuk->qty_sisa);
    }

    public function test_it_sets_adjustment_type_to_koreksi_when_weight_increases()
    {
        // Arrange
        $admin = User::factory()->create();
        $this->actingAs($admin);

        $barang = Barang::factory()->create();
        $petani = Petani::factory()->create();
        
        $stokMasuk = StokMasuk::create([
            'barang_id' => $barang->id,
            'petani_id' => $petani->id,
            'no_label' => '1',
            'qty_awal' => 10,
            'qty_sisa' => 10,
            'bobot_tersisa' => 100.00,
            'tgl_masuk' => now(),
            'tanggal_kadaluarsa' => now()->addDays(30),
            'status_bayar' => 'lunas',
        ]);

        // Act
        $adjustment = $this->stokService->adjustStock($stokMasuk, 105.00);

        // Assert
        $this->assertEquals('koreksi', $adjustment->adjustment_type);
    }
}
