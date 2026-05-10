<?php

namespace Tests\Unit\Services;

use App\Models\Petani;
use App\Models\StokMasuk;
use App\Models\Hutang;
use App\Services\HutangService;
use App\Services\ReportingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HutangServiceTest extends TestCase
{
    use RefreshDatabase;

    protected $hutangService;
    protected $petani;

    protected function setUp(): void
    {
        parent::setUp();
        // Mock ReportingService or just use a real one if it's simple
        $this->hutangService = new HutangService(new ReportingService());
        $this->petani = Petani::factory()->create();
    }

    public function testHandlePembayaran()
    {
        $stokMasuk = StokMasuk::factory()->create(['petani_id' => $this->petani->id]);
        $hutang = Hutang::create([
            'stok_masuk_id' => $stokMasuk->id,
            'total_tagihan' => 1000000,
            'sisa_tagihan' => 1000000,
            'status' => 'belum_lunas',
        ]);

        $data = [
            'hutang_id' => $hutang->id,
            'nominal' => 1000000,
            'tgl_bayar' => now()->format('Y-m-d'),
        ];

        $this->hutangService->handlePembayaran($data);

        $this->assertDatabaseHas('hutangs', [
            'id' => $hutang->id,
            'sisa_tagihan' => 0,
            'status' => 'waiting_confirmation',
        ]);

        $this->assertDatabaseHas('pembayarans', [
            'hutang_id' => $hutang->id,
            'nominal' => 1000000,
        ]);
    }

    public function testHandleVerificationApprove()
    {
        $stokMasuk = StokMasuk::factory()->create(['petani_id' => $this->petani->id]);
        $hutang = Hutang::create([
            'stok_masuk_id' => $stokMasuk->id,
            'total_tagihan' => 1000000,
            'sisa_tagihan' => 0,
            'status' => 'waiting_confirmation',
        ]);

        $this->hutangService->handleVerification($hutang->id, 'approve', $this->petani->id);

        $this->assertDatabaseHas('hutangs', [
            'id' => $hutang->id,
            'status' => 'lunas',
        ]);
    }

    public function testBatchApproval()
    {
        $stok1 = StokMasuk::factory()->create(['petani_id' => $this->petani->id]);
        $h1 = Hutang::create(['stok_masuk_id' => $stok1->id, 'total_tagihan' => 500, 'sisa_tagihan' => 0, 'status' => 'waiting_confirmation']);

        $stok2 = StokMasuk::factory()->create(['petani_id' => $this->petani->id]);
        $h2 = Hutang::create(['stok_masuk_id' => $stok2->id, 'total_tagihan' => 500, 'sisa_tagihan' => 0, 'status' => 'waiting_confirmation']);

        $count = $this->hutangService->batchApproval([$h1->id, $h2->id], $this->petani->id);

        $this->assertEquals(2, $count);
        $this->assertDatabaseHas('hutangs', ['id' => $h1->id, 'status' => 'lunas']);
        $this->assertDatabaseHas('hutangs', ['id' => $h2->id, 'status' => 'lunas']);
    }
}
