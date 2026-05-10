<?php

namespace Tests\Feature;

use App\Models\Barang;
use App\Models\Petani;
use App\Models\StokMasuk;
use App\Models\Hutang;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class StokMasukTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutMiddleware();
        $this->actingAs(User::factory()->create());
        Storage::fake('public');
    }

    public function test_can_store_stok_masuk_lunas()
    {
        $barang = Barang::factory()->create(['masa_simpan_hari' => 30]);
        $petani = Petani::factory()->create();

        $payload = [
            'barang_id' => $barang->id,
            'petani_id' => $petani->id,
            'qty_awal' => 10,
            'bobot_awal' => 100.00,
            'status_bayar' => 'lunas',
            'total_bayar' => 1000000,
            'nota_bayar' => UploadedFile::fake()->image('nota.jpg'),
            'foto_bukti' => UploadedFile::fake()->image('bukti.jpg'),
        ];

        $response = $this->post(route('stok-masuk.store'), $payload);

        $stokMasuk = StokMasuk::latest()->first();
        $response->assertRedirect(route('stok-masuk.success', $stokMasuk));
        
        $this->assertDatabaseHas('stok_masuks', [
            'id' => $stokMasuk->id,
            'barang_id' => $barang->id,
            'petani_id' => $petani->id,
            'qty_awal' => 10,
            'bobot_tersisa' => 100.00,
            'status_bayar' => 'lunas',
        ]);

        $this->assertEquals(now()->addDays(30)->toDateString(), $stokMasuk->tanggal_kadaluarsa->toDateString());

        $this->assertDatabaseCount('hutangs', 0);
    }

    public function test_can_store_stok_masuk_hutang()
    {
        $barang = Barang::factory()->create(['masa_simpan_hari' => 60]);
        $petani = Petani::factory()->create();

        $payload = [
            'barang_id' => $barang->id,
            'petani_id' => $petani->id,
            'qty_awal' => 20,
            'bobot_awal' => 200.00,
            'status_bayar' => 'hutang',
            'total_tagihan' => 5000000,
            'jatuh_tempo' => now()->addDays(30)->format('Y-m-d'),
            'foto_bukti' => UploadedFile::fake()->image('bukti.jpg'),
        ];

        $response = $this->post(route('stok-masuk.store'), $payload);

        $stokMasuk = StokMasuk::latest()->first();
        $response->assertRedirect(route('stok-masuk.success', $stokMasuk));
        
        $this->assertEquals(20, $stokMasuk->qty_awal);
        $this->assertEquals(200.00, $stokMasuk->bobot_tersisa);
        $this->assertEquals('hutang', $stokMasuk->status_bayar);
        $this->assertEquals(now()->addDays(60)->format('Y-m-d'), $stokMasuk->tanggal_kadaluarsa->format('Y-m-d'));

        $this->assertDatabaseHas('hutangs', [
            'stok_masuk_id' => $stokMasuk->id,
            'total_tagihan' => 5000000,
            'status' => 'belum_lunas',
        ]);
    }

    public function test_stok_masuk_validation()
    {
        $response = $this->post(route('stok-masuk.store'), []);

        $response->assertSessionHasErrors(['petani_id', 'barang_id', 'qty_awal', 'bobot_awal', 'status_bayar', 'foto_bukti']);
    }
}
