<?php

namespace Tests\Feature;

use App\Models\Barang;
use App\Models\StokMasuk;
use App\Models\StokKeluar;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class StokKeluarTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutMiddleware();
        $this->actingAs(User::factory()->create());
        Storage::fake('public');
    }

    public function test_can_store_stok_keluar_fefo_single_batch()
    {
        $barang = Barang::factory()->create();
        $stokMasuk = StokMasuk::factory()->create([
            'barang_id' => $barang->id,
            'qty_awal' => 100,
            'qty_sisa' => 100,
            'bobot_tersisa' => 100.00,
            'tanggal_kadaluarsa' => now()->addDays(10)->format('Y-m-d'),
        ]);

        $payload = [
            'barang_id' => $barang->id,
            'bobot_keluar' => 40,
            'catatan' => 'Test keluar 40',
            'total_harga' => 400000,
            'nota_penerimaan' => UploadedFile::fake()->image('nota.jpg'),
            'foto_bukti' => UploadedFile::fake()->image('bukti.jpg'),
        ];

        $response = $this->post(route('stok-keluar.store'), $payload);

        $response->assertRedirect(route('stok-keluar.success'));
        
        $stokMasuk->refresh();
        $this->assertEquals(60.00, $stokMasuk->bobot_tersisa);

        $this->assertDatabaseHas('stok_keluars', [
            'stok_masuk_id' => $stokMasuk->id,
            'barang_id' => $barang->id,
            'bobot_keluar' => 40,
            'catatan' => 'Test keluar 40',
        ]);
    }

    public function test_can_store_stok_keluar_fefo_multiple_batches()
    {
        $barang = Barang::factory()->create();
        
        // Batch 1: Expired in 5 days, 50 Kg
        $batch1 = StokMasuk::factory()->create([
            'barang_id' => $barang->id,
            'qty_awal' => 50,
            'qty_sisa' => 50,
            'bobot_tersisa' => 50.00,
            'tanggal_kadaluarsa' => now()->addDays(5)->format('Y-m-d'),
        ]);

        // Batch 2: Expired in 10 days, 100 Kg
        $batch2 = StokMasuk::factory()->create([
            'barang_id' => $barang->id,
            'qty_awal' => 100,
            'qty_sisa' => 100,
            'bobot_tersisa' => 100.00,
            'tanggal_kadaluarsa' => now()->addDays(10)->format('Y-m-d'),
        ]);

        // Request 80 Kg
        $payload = [
            'barang_id' => $barang->id,
            'bobot_keluar' => 80,
            'total_harga' => 800000,
            'nota_penerimaan' => UploadedFile::fake()->image('nota.jpg'),
            'foto_bukti' => UploadedFile::fake()->image('bukti.jpg'),
        ];

        $response = $this->post(route('stok-keluar.store'), $payload);

        $response->assertRedirect(route('stok-keluar.success'));

        $batch1->refresh();
        $batch2->refresh();

        // Batch 1 should be empty
        $this->assertEquals(0, $batch1->bobot_tersisa);
        // Batch 2 should have 70 left (100 - (80 - 50))
        $this->assertEquals(70.00, $batch2->bobot_tersisa);

        $this->assertDatabaseCount('stok_keluars', 2);
        $this->assertDatabaseHas('stok_keluars', ['stok_masuk_id' => $batch1->id, 'bobot_keluar' => 50]);
        $this->assertDatabaseHas('stok_keluars', ['stok_masuk_id' => $batch2->id, 'bobot_keluar' => 30]);
    }

    public function test_cannot_store_stok_keluar_if_insufficient_stock()
    {
        $barang = Barang::factory()->create();
        StokMasuk::factory()->create([
            'barang_id' => $barang->id,
            'bobot_tersisa' => 50.00,
        ]);

        $payload = [
            'barang_id' => $barang->id,
            'bobot_keluar' => 60,
            'total_harga' => 600000,
            'nota_penerimaan' => UploadedFile::fake()->image('nota.jpg'),
            'foto_bukti' => UploadedFile::fake()->image('bukti.jpg'),
        ];

        $response = $this->from(route('stok-keluar.create'))->post(route('stok-keluar.store'), $payload);

        $response->assertRedirect(route('stok-keluar.create'));
        $response->assertSessionHasErrors('bobot_keluar');
        
        $this->assertDatabaseCount('stok_keluars', 0);
    }
}
