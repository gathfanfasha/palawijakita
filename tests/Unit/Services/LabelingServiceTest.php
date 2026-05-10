<?php

namespace Tests\Unit\Services;

use App\Models\StokMasuk;
use App\Services\LabelingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LabelingServiceTest extends TestCase
{
    use RefreshDatabase;

    protected $labelingService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->labelingService = new LabelingService();
    }

    public function testGetSmallestAvailableLabelEmpty()
    {
        $label = $this->labelingService->getSmallestAvailableLabel();
        $this->assertEquals(1, $label);
    }

    public function testGetSmallestAvailableLabelWithGaps()
    {
        // Mock some used labels
        StokMasuk::factory()->create(['no_label' => '1', 'bobot_tersisa' => 10]);
        StokMasuk::factory()->create(['no_label' => '3', 'bobot_tersisa' => 5]);

        $label = $this->labelingService->getSmallestAvailableLabel();
        $this->assertEquals(2, $label);
    }

    public function testGetSmallestAvailableLabelReusingEmpty()
    {
        StokMasuk::factory()->create(['no_label' => '1', 'bobot_tersisa' => 0]); // Should be available
        StokMasuk::factory()->create(['no_label' => '2', 'bobot_tersisa' => 10]);

        $label = $this->labelingService->getSmallestAvailableLabel();
        $this->assertEquals(1, $label);
    }

    public function testGetSmallestAvailableLabelSequence()
    {
        StokMasuk::factory()->create(['no_label' => '1', 'bobot_tersisa' => 10]);
        StokMasuk::factory()->create(['no_label' => '2', 'bobot_tersisa' => 10]);

        $label = $this->labelingService->getSmallestAvailableLabel();
        $this->assertEquals(3, $label);
    }
}
