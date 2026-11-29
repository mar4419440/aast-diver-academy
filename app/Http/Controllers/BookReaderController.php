<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class BookReaderController extends Controller
{
    /**
     * Stream PDF for in-browser reading.
     */
    public function stream(Book $book): BinaryFileResponse
    {
        Gate::authorize('view', $book);

        $path = $this->resolveBookPath($book);

        return response()->file($path, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . basename($path) . '"',
        ]);
    }

    /**
     * Download book if allowed by admin.
     */
    public function download(Book $book): BinaryFileResponse
    {
        Gate::authorize('view', $book);

        if (! $book->allow_download) {
            abort(403, 'التحميل غير متاح لهذا الكتاب، مسموح فقط بالقراءة المباشرة.');
        }

        $path = $this->resolveBookPath($book);

        return response()->download($path, basename($path), [
            'Content-Type' => 'application/pdf',
        ]);
    }

    protected function resolveBookPath(Book $book): string
    {
        $path = storage_path('app/' . $book->file_path);

        // If file doesn't exist yet in storage/app/books/, generate a placeholder PDF so preview works gracefully
        if (! file_exists($path)) {
            $dir = dirname($path);
            if (! file_exists($dir)) {
                mkdir($dir, 0755, true);
            }

            // Create placeholder PDF using TCPDF
            $pdf = new \TCPDF();
            $pdf->setPrintHeader(false);
            $pdf->setPrintFooter(false);
            $pdf->AddPage();
            $pdf->SetFont('dejavusans', 'B', 16);
            $pdf->Write(10, $book->title_ar . "\n\n");
            $pdf->SetFont('dejavusans', '', 12);
            $pdf->Write(8, $book->title_en . "\n\n");
            $pdf->Write(8, "AAST Diving Academy - Certified Reference Material\n");
            $pdf->Write(8, "Security Clearance: Role Restricted Access\n");
            $pdf->Output($path, 'F');
        }

        return $path;
    }
}
