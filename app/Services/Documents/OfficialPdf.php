<?php

namespace App\Services\Documents;

use Barryvdh\DomPDF\Facade\Pdf;
use Barryvdh\DomPDF\PDF as PdfDocument;

class OfficialPdf
{
    /**
     * Render an official document. The view should @extends('documents.letterhead').
     * Page numbers are drawn with dompdf's page_text after the pages exist.
     */
    public static function make(string $view, array $data, ?string $runningHeader = null): PdfDocument
    {
        if ($runningHeader !== null) {
            $data['runningHeader'] = $runningHeader;
        }

        $fontDir = storage_path('fonts');
        if (! is_dir($fontDir)) {
            mkdir($fontDir, 0775, true);
        }

        $pdf = Pdf::loadView($view, $data);
        $pdf->setPaper('a4', 'portrait');
        $pdf->render();

        $dompdf = $pdf->getDomPDF();
        $canvas = $dompdf->getCanvas();
        $metrics = $dompdf->getFontMetrics();
        $font = $metrics->getFont(\App\Support\Letterhead::documentFamily(), 'normal')
            ?: $metrics->getFont('DejaVu Sans', 'normal');
        $canvas->page_text(
            248,
            $canvas->get_height() - 18,
            'Page {PAGE_NUM} of {PAGE_COUNT}',
            $font,
            9,
            [0.2, 0.22, 0.24]
        );

        return $pdf;
    }
}
