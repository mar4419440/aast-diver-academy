<?php

namespace App\Observers;

use App\Models\DivePlan;

class DivePlanObserver
{
    /**
     * Handle the DivePlan "created" event.
     * Auto-generate SKU as DP-{id} immediately after creation.
     */
    public function created(DivePlan $divePlan): void
    {
        if (empty($divePlan->sku)) {
            $divePlan->sku = 'DP-' . $divePlan->id;
            $divePlan->saveQuietly();
        }
    }

    /**
     * Handle the DivePlan "saving" event.
     * Ensure SKU is set if ID exists.
     */
    public function saving(DivePlan $divePlan): void
    {
        if (! empty($divePlan->id) && empty($divePlan->sku)) {
            $divePlan->sku = 'DP-' . $divePlan->id;
        }
    }
}
