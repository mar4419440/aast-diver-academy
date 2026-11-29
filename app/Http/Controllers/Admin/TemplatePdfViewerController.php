<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FormTemplate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class TemplatePdfViewerController extends Controller
{
    /**
     * Stream the raw PDF template file for the Admin PDF Coordinate Inspector.
     */
    public function streamPdf(Request $request, FormTemplate $template): BinaryFileResponse
    {
        // Enforce Admin check
        if (! auth()->check() || ! auth()->user()->hasRole('admin')) {
            abort(403, 'Unauthorized access to template PDF.');
        }

        $relativePath = $template->original_pdf_path;
        $candidates = [
            storage_path('app/' . $relativePath),
            storage_path('app/pdf_templates/' . basename($relativePath)),
            storage_path('app/pdf_templates/' . $template->slug . '.pdf'),
            base_path('referance of pdfs/' . basename($relativePath)),
        ];

        $filePath = null;
        foreach ($candidates as $candidate) {
            if (file_exists($candidate) && is_file($candidate)) {
                $filePath = $candidate;
                break;
            }
        }

        if (! $filePath) {
            abort(404, "Original template PDF file not found for template #{$template->id}.");
        }

        return response()->file($filePath, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . basename($filePath) . '"',
            'Cache-Control' => 'no-cache, no-store, must-revalidate',
        ]);
    }
}
