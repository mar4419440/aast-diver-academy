<?php

require __DIR__ . '/../vendor/autoload.php';

$parser = new \Smalot\PdfParser\Parser();
$pdf = $parser->parseFile(__DIR__ . '/../storage/app/pdf_templates/2-Dive Plan-1.pdf');

echo "--- DETAILS FOR 2-Dive Plan-1.pdf ---" . PHP_EOL;
$pages = $pdf->getPages();
echo "Total pages: " . count($pages) . PHP_EOL;

foreach ($pages as $index => $page) {
    echo "=== PAGE " . ($index + 1) . " ===" . PHP_EOL;
    $text = $page->getText();
    echo substr($text, 0, 1500) . PHP_EOL;
    echo "----------------------------" . PHP_EOL;
}
