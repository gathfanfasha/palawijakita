<?php

namespace App\Services;

use App\Models\StokMasuk;

class LabelingService
{
    /**
     * Get the smallest available numeric label ID.
     * A label is "available" if its bobot_tersisa is zero.
     *
     * @return int
     */
    public function getSmallestAvailableLabel(): int
    {
        // Get all labels that are currently in use (bobot_tersisa > 0)
        $usedLabels = StokMasuk::where('bobot_tersisa', '>', 0)
            ->pluck('no_label')
            ->map(fn($label) => (int) $label)
            ->filter(fn($label) => $label > 0)
            ->unique()
            ->toArray();

        if (empty($usedLabels)) {
            return 1;
        }

        sort($usedLabels);

        $smallest = 1;
        foreach ($usedLabels as $label) {
            if ($label == $smallest) {
                $smallest++;
            } elseif ($label > $smallest) {
                return $smallest;
            }
        }

        return $smallest;
    }
}
