<?php

namespace App\Http\Controllers;

use App\Models\DivePlan;
use App\Services\PdfOverlayService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\URL;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class PlanPdfController extends Controller
{
    public function __construct(protected PdfOverlayService $pdfOverlayService)
    {
    }

    /**
     * Export and stream/download the PDF.
     * Enforces strict server-side policy check (only plan owner or admin).
     */
    public function export(Request $request, DivePlan $divePlan): BinaryFileResponse
    {
        Gate::authorize('export', $divePlan);

        $filePath = $this->pdfOverlayService->generate($divePlan);

        $downloadName = 'AAST_Plan_' . ($divePlan->sku ?: 'DP-' . $divePlan->id) . '.pdf';

        if ($request->query('view') === '1') {
            return response()->file($filePath, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'inline; filename="' . $downloadName . '"',
            ]);
        }

        return response()->download($filePath, $downloadName, [
            'Content-Type' => 'application/pdf',
        ]);
    }

    /**
     * Generate a temporary signed download URL for safe sharing.
     */
    public function signedUrl(DivePlan $divePlan): string
    {
        Gate::authorize('export', $divePlan);

        return URL::temporarySignedRoute(
            'plans.signed_download',
            now()->addMinutes(30),
            ['divePlan' => $divePlan->id]
        );
    }

    /**
     * Serve PDF through temporary signed URL.
     */
    public function signedDownload(Request $request, DivePlan $divePlan): BinaryFileResponse
    {
        if (! $request->hasValidSignature()) {
            abort(403, 'رابط التحميل غير صالح أو منتهي الصلاحية (Invalid or expired signed download link).');
        }

        $filePath = $this->pdfOverlayService->generate($divePlan);
        $downloadName = 'AAST_Plan_' . ($divePlan->sku ?: 'DP-' . $divePlan->id) . '.pdf';

        return response()->download($filePath, $downloadName, [
            'Content-Type' => 'application/pdf',
        ]);
    }
}
