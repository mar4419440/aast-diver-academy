<?php

namespace App\Services;

use App\Models\DivePlan;
use ArPHP\I18N\Arabic;
use Exception;
use setasign\Fpdi\Tfpdf\Fpdi;

class PdfOverlayService
{
    protected Arabic $arabic;

    public function __construct()
    {
        $this->arabic = new Arabic();
    }

    /**
     * Generate and overlay dive plan values on top of the original template PDF.
     *
     * @param DivePlan $divePlan
     * @return string Absolute file path to the generated PDF
     * @throws Exception
     */
    public function generate(DivePlan $divePlan): string
    {
        $divePlan->loadMissing(['formTemplate.fields.options', 'values']);

        $template = $divePlan->formTemplate;
        if (! $template || empty($template->original_pdf_path)) {
            throw new Exception("Form template or original PDF path is missing for plan #{$divePlan->id}.");
        }

        // Locate original PDF file
        $relativePath = $template->original_pdf_path;
        $originalPdfPath = storage_path('app/' . $relativePath);

        if (! file_exists($originalPdfPath)) {
            // Check in pdf_templates fallback directory
            $fallback = storage_path('app/pdf_templates/' . basename($relativePath));
            if (file_exists($fallback)) {
                $originalPdfPath = $fallback;
            } else {
                throw new Exception("Original template PDF not found at: {$originalPdfPath}");
            }
        }

        // Initialize tFPDF + FPDI instance with full UTF-8 TrueType Arabic font support
        $pdf = new Fpdi();
        $pdf->SetAutoPageBreak(false);

        // Register UTF-8 DejaVu font bundled with tFPDF
        $pdf->AddFont('DejaVu', '', 'DejaVuSansCondensed.ttf', true);
        $pdf->AddFont('DejaVu', 'B', 'DejaVuSansCondensed-Bold.ttf', true);
        $pdf->SetFont('DejaVu', '', 10);
        $pdf->SetTextColor(20, 30, 80); // Professional navy text for filled inputs

        // Load original template PDF
        $pageCount = $pdf->setSourceFile($originalPdfPath);

        // Pre-map field values
        $valuesMap = $divePlan->values->pluck('value', 'field_key')->toArray();

        // Process each page
        for ($pageNo = 1; $pageNo <= $pageCount; $pageNo++) {
            $templateId = $pdf->importPage($pageNo);
            $size = $pdf->getTemplateSize($templateId);

            $pdf->AddPage($size['orientation'], [$size['width'], $size['height']]);
            $pdf->useTemplate($templateId);

            // Stamp SKU on first page header
            if ($pageNo === 1 && ! empty($divePlan->sku)) {
                $pdf->SetFont('DejaVu', 'B', 10);
                $pdf->SetTextColor(190, 20, 20); // Red accent for SKU
                $pdf->SetXY($size['width'] - 55, 8);
                $pdf->Cell(45, 8, 'SKU: ' . $divePlan->sku, 0, 0, 'R');
                $pdf->SetTextColor(20, 30, 80); // Reset color
            }

            // Get fields for this page
            $pageFields = $template->fields->where('page', $pageNo);

            foreach ($pageFields as $field) {
                $val = $valuesMap[$field->field_key] ?? null;

                // If not in valuesMap, check if it's the diver_name on divePlan
                if ($val === null && $field->is_diver_name) {
                    $val = $divePlan->diver_name;
                }

                if ($val === null || $val === '') {
                    continue;
                }

                $width = (float) $field->width > 0 ? (float) $field->width : 80;
                $height = (float) $field->height > 0 ? (float) $field->height : 5;

                // Handle Checkbox / Yes-No fields
                $valStr = strtolower(trim((string) $val));
                $isYesNoField = str_contains($field->field_key, 'completed') || 
                                str_contains($field->field_key, 'established') || 
                                str_contains($field->field_key, 'emergency_sheet') || 
                                ($width <= 10 && ($field->type === 'checkbox' || str_contains($valStr, 'yes') || str_contains($valStr, 'no')));

                if ($isYesNoField) {
                    $isYes = in_array($valStr, ['1', 'true', 'yes', 'on']) || str_starts_with($valStr, 'yes') || str_contains($valStr, 'نعم');
                    $isNo = in_array($valStr, ['0', 'false', 'no', 'off']) || str_starts_with($valStr, 'no') || str_contains($valStr, 'لا');

                    $pdf->SetFont('DejaVu', 'B', 10);
                    $pdf->SetTextColor(10, 30, 90);

                    if ($isYes) {
                        $pdf->SetXY((float) $field->x, (float) $field->y);
                        $pdf->Cell(6, 5, 'X', 0, 0, 'C');
                    } elseif ($isNo) {
                        // Offset by ~21mm to mark the No box
                        $pdf->SetXY((float) $field->x + 21.0, (float) $field->y);
                        $pdf->Cell(6, 5, 'X', 0, 0, 'C');
                    }
                    continue;
                }

                if ($field->type === 'checkbox') {
                    $isChecked = in_array($valStr, ['1', 'true', 'yes', 'on']);
                    if ($isChecked) {
                        $pdf->SetFont('DejaVu', 'B', 10);
                        $pdf->SetTextColor(10, 30, 90);
                        $pdf->SetXY((float) $field->x, (float) $field->y);
                        $pdf->Cell($width, $height, 'X', 0, 0, 'C');
                    }
                    continue;
                }

                // Format text string
                $text = trim((string) $val);
                $isArabic = (bool) preg_match('/[\x{0600}-\x{06FF}]/u', $text);
                $shapedText = $isArabic ? $this->arabic->utf8Glyphs($text) : $text;

                // Set dynamic font size based on cell width and text length
                $len = mb_strlen($text);
                $fontSize = 8.5;
                if ($width <= 35 || $len > 35) {
                    $fontSize = 7.5;
                }
                if ($width <= 22 || $len > 50) {
                    $fontSize = 6.8;
                }

                $pdf->SetFont('DejaVu', 'B', $fontSize);

                // Ensure text strictly fits inside cell width for single-line cells
                if ($height <= 6.0) {
                    while ($fontSize > 5.2 && $pdf->GetStringWidth($shapedText) > ($width - 1.5)) {
                        $fontSize -= 0.4;
                        $pdf->SetFont('DejaVu', 'B', $fontSize);
                    }
                }

                $pdf->SetTextColor(10, 35, 100); // Sharp navy ink color
                $pdf->SetXY((float) $field->x, (float) $field->y);

                // Choose alignment: center for small table cells, left for lines and fields
                $align = ($width <= 35 && ! str_contains($field->field_key, 'location')) ? 'C' : 'L';

                // For single-line cells (height <= 6), use Cell() to prevent accidental line wrapping
                if ($height <= 6.0) {
                    $pdf->Cell($width, $height, $shapedText, 0, 0, $align);
                } else {
                    $pdf->MultiCell($width, $height, $shapedText, 0, $align);
                }
            }
        }

        // Ensure export directory exists
        $exportDir = storage_path('app/exported_plans');
        if (! file_exists($exportDir)) {
            mkdir($exportDir, 0755, true);
        }

        $filename = 'plan_' . ($divePlan->sku ?: 'DP-' . $divePlan->id) . '.pdf';
        $outputPath = $exportDir . DIRECTORY_SEPARATOR . $filename;

        $pdf->Output('F', $outputPath);

        return $outputPath;
    }
}
