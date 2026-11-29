<?php

namespace App\Jobs;

use App\Models\DivePlan;
use App\Services\PdfOverlayService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class GeneratePlanPdfJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(public DivePlan $divePlan)
    {
    }

    /**
     * Execute the job.
     */
    public function handle(PdfOverlayService $overlayService): void
    {
        try {
            $path = $overlayService->generate($this->divePlan);
            Log::info("Generated PDF for DivePlan SKU: {$this->divePlan->sku} at: {$path}");
        } catch (\Throwable $e) {
            Log::error("Failed to generate PDF for DivePlan #{$this->divePlan->id}: " . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
            ]);
            throw $e;
        }
    }
}
