<?php

namespace Tests\Feature;

use App\Models\Barang;
use App\Models\Hutang;
use App\Models\Petani;
use App\Models\StokMasuk;
use App\Models\User;
use App\Services\StokService;
use App\Services\HutangService;
use App\Services\WaNotificationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;
use Carbon\Carbon;

class WmsIntegrationTest extends TestCase
{
    use RefreshDatabase;

    protected $stokService;
    protected $hutangService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->stokService = app(StokService::class);
        $this->hutangService = app(HutangService::class);
    }

    #[\PHPUnit\Framework\Attributes\Test]
    public function test_fefo_extraction()
    {
        // 1. Setup Barang
        $barang = Barang::create([
            'nama_barang' => 'Jagung',
            'masa_simpan_hari' => 30
        ]);

        $petani = Petani::factory()->create();

        // 2. Insert stock with different expiry dates
        // Stock A: Expires in 10 days
        $stokA = $this->stokService->handleMasuk([
            'barang_id' => $barang->id,
            'petani_id' => $petani->id,
            'qty_awal' => 10,
            'bobot_awal' => 100,
            'tanggal_kadaluarsa' => now()->addDays(10)->format('Y-m-d'),
            'status_bayar' => 'lunas'
        ]);

        // Stock B: Expires in 5 days (arrived later but expires sooner)
        $stokB = $this->stokService->handleMasuk([
            'barang_id' => $barang->id,
            'petani_id' => $petani->id,
            'qty_awal' => 10,
            'bobot_awal' => 100,
            'tanggal_kadaluarsa' => now()->addDays(5)->format('Y-m-d'),
            'status_bayar' => 'lunas'
        ]);

        // 3. Extract 150kg
        $result = $this->stokService->handleKeluar([
            'barang_id' => $barang->id,
            'bobot_keluar' => 150,
        ]);

        // 4. Verify FEFO: Stok B (expires in 5 days) should be taken first
        $this->assertEquals(150, $result['total_deducted']);
        $this->assertCount(2, $result['instructions']);
        
        // First instruction should be Stok B
        $this->assertEquals($stokB->no_label, $result['instructions'][0]['no_label']);
        $this->assertEquals(100, $result['instructions'][0]['bobot_diambil']);
        
        // Second instruction should be Stok A
        $this->assertEquals($stokA->no_label, $result['instructions'][1]['no_label']);
        $this->assertEquals(50, $result['instructions'][1]['bobot_diambil']);

        // Verify remaining stock
        $this->assertEquals(0, StokMasuk::find($stokB->id)->bobot_tersisa);
        $this->assertEquals(50, StokMasuk::find($stokA->id)->bobot_tersisa);
    }

    #[\PHPUnit\Framework\Attributes\Test]
    public function test_label_recycling()
    {
        $barang = Barang::create(['nama_barang' => 'Jagung', 'masa_simpan_hari' => 30]);
        $petani = Petani::factory()->create();

        // 1. Fill Label 1 and 2
        $stok1 = $this->stokService->handleMasuk([
            'barang_id' => $barang->id,
            'petani_id' => $petani->id,
            'qty_awal' => 10,
            'bobot_awal' => 100,
            'status_bayar' => 'lunas'
        ]);
        $this->assertEquals("1", $stok1->no_label);

        $stok2 = $this->stokService->handleMasuk([
            'barang_id' => $barang->id,
            'petani_id' => $petani->id,
            'qty_awal' => 10,
            'bobot_awal' => 100,
            'status_bayar' => 'lunas'
        ]);
        $this->assertEquals("2", $stok2->no_label);

        // 2. Empty Label 1
        $this->stokService->handleKeluar([
            'barang_id' => $barang->id,
            'bobot_keluar' => 100, // This should take from Label 1 if it's the oldest
        ]);
        
        $stok1->refresh();
        $this->assertEquals(0, $stok1->bobot_tersisa);

        // 3. Insert new stock, should get Label 1
        $stok3 = $this->stokService->handleMasuk([
            'barang_id' => $barang->id,
            'petani_id' => $petani->id,
            'qty_awal' => 10,
            'bobot_awal' => 100,
            'status_bayar' => 'lunas'
        ]);
        $this->assertEquals("1", $stok3->no_label);
    }

    #[\PHPUnit\Framework\Attributes\Test]
    public function test_debt_workflow()
    {
        $barang = Barang::create(['nama_barang' => 'Jagung', 'masa_simpan_hari' => 30]);
        $userPetani = User::factory()->create(['role' => 'petani']);
        $petani = Petani::factory()->create([
            'user_id' => $userPetani->id,
            'nama_petani' => 'Petani A',
            'no_wa' => '08123456789'
        ]);

        // 1. Admin records stock entry as debt
        $stok = $this->stokService->handleMasuk([
            'barang_id' => $barang->id,
            'petani_id' => $petani->id,
            'qty_awal' => 10,
            'bobot_awal' => 100,
            'status_bayar' => 'hutang',
            'total_tagihan' => 1000000
        ]);

        $hutang = Hutang::where('stok_masuk_id', $stok->id)->first();
        $this->assertEquals('belum_lunas', $hutang->status);
        $this->assertEquals(1000000, $hutang->sisa_tagihan);

        // 2. Admin records payment
        $this->hutangService->handlePembayaran([
            'hutang_id' => $hutang->id,
            'tgl_bayar' => now()->format('Y-m-d'),
            'nominal' => 1000000
        ]);

        $hutang->refresh();
        $this->assertEquals('waiting_confirmation', $hutang->status);
        $this->assertEquals(0, $hutang->sisa_tagihan);

        // 3. Petani approves
        $this->actingAs($userPetani);
        $this->hutangService->handleVerification($hutang->id, 'approve', $petani->id);

        $hutang->refresh();
        $this->assertEquals('lunas', $hutang->status);

        // 4. Test Dispute
        $stok2 = $this->stokService->handleMasuk([
            'barang_id' => $barang->id,
            'petani_id' => $petani->id,
            'qty_awal' => 10,
            'bobot_awal' => 100,
            'status_bayar' => 'hutang',
            'total_tagihan' => 500000
        ]);
        $hutang2 = Hutang::where('stok_masuk_id', $stok2->id)->first();
        
        $this->hutangService->handlePembayaran([
            'hutang_id' => $hutang2->id,
            'tgl_bayar' => now()->format('Y-m-d'),
            'nominal' => 500000
        ]);

        $this->hutangService->handleVerification($hutang2->id, 'dispute', $petani->id);
        $hutang2->refresh();
        $this->assertEquals('disputed', $hutang2->status);
    }

    #[\PHPUnit\Framework\Attributes\Test]
    public function test_alarm_logic()
    {
        $this->mock(WaNotificationService::class, function ($mock) {
            $mock->shouldReceive('sendSummaryAlertToAdmin')->once()->andReturn(true);
        });

        $barang = Barang::create([
            'nama_barang' => 'Jagung',
            'masa_simpan_hari' => 30,
            'alert_before_expiry' => 7,
            'max_storage_days' => 30
        ]);
        $petani = Petani::factory()->create();

        // 1. Expiring stock (expires in 3 days)
        $this->stokService->handleMasuk([
            'barang_id' => $barang->id,
            'petani_id' => $petani->id,
            'qty_awal' => 10,
            'bobot_awal' => 100,
            'tanggal_kadaluarsa' => now()->addDays(3)->format('Y-m-d'),
            'status_bayar' => 'lunas'
        ]);

        // 2. Stagnant stock (created 31 days ago)
        Carbon::setTestNow(now()->subDays(31));
        $this->stokService->handleMasuk([
            'barang_id' => $barang->id,
            'petani_id' => $petani->id,
            'qty_awal' => 10,
            'bobot_awal' => 100,
            'status_bayar' => 'lunas'
        ]);
        Carbon::setTestNow(); // Reset time

        $this->artisan('sys:alarm')
            ->expectsOutput('Checking system status and generating alerts...')
            ->expectsOutput('System alarms sent successfully.')
            ->assertExitCode(0);
    }

    #[\PHPUnit\Framework\Attributes\Test]
    public function test_photo_storage()
    {
        Storage::fake('public');

        $barang = Barang::create(['nama_barang' => 'Jagung', 'masa_simpan_hari' => 30]);
        $petani = Petani::factory()->create();

        // 1. Test Stock In Photo
        $fileIn = UploadedFile::fake()->image('bukti_masuk.jpg');
        $stok = $this->stokService->handleMasuk([
            'barang_id' => $barang->id,
            'petani_id' => $petani->id,
            'qty_awal' => 10,
            'bobot_awal' => 100,
            'status_bayar' => 'lunas',
            'foto_bukti' => $fileIn
        ]);

        $this->assertNotNull($stok->foto_bukti);
        Storage::disk('public')->assertExists($stok->foto_bukti);

        // 2. Test Stock Out Photo
        $fileOut = UploadedFile::fake()->image('bukti_keluar.jpg');
        $this->stokService->handleKeluar([
            'barang_id' => $barang->id,
            'bobot_keluar' => 50,
            'foto_bukti' => $fileOut
        ]);

        $stokKeluar = \App\Models\StokKeluar::latest()->first();
        $this->assertNotNull($stokKeluar->foto_bukti);
        Storage::disk('public')->assertExists($stokKeluar->foto_bukti);
    }
}
