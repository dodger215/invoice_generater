<?php

namespace App\Services;

use Barryvdh\DomPDF\Facade\Pdf;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\Shared\Html;
use Illuminate\Support\Facades\Blade;

class ExportService
{
    /**
     * Export HTML template to PDF.
     *
     * @param string $html The raw HTML template
     * @param array $data Data to render within the template
     * @param string $filename Default filename
     * @return \Illuminate\Http\Response
     */
    public function toPdf(string $html, array $data, string $filename = 'document.pdf')
    {
        // Render the HTML with data using Blade (if it contains blade directives) 
        // or simple string replacement. We'll use Blade::render for power.
        $renderedHtml = Blade::render($html, $data);

        $pdf = Pdf::loadHTML($renderedHtml);
        
        return $pdf->download($filename);
    }

    /**
     * Export HTML template to DOCX.
     * 
     * Note: PHPWord's HTML support is limited. For best results, use standard 
     * HTML tags and inline styles.
     *
     * @param string $html The raw HTML template
     * @param array $data Data to render within the template
     * @param string $filename Default filename
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse
     */
    public function toDocx(string $html, array $data, string $filename = 'document.docx')
    {
        $renderedHtml = Blade::render($html, $data);

        $phpWord = new PhpWord();
        $section = $phpWord->addSection();
        
        // Add HTML content
        Html::addHtml($section, $renderedHtml, false, false);

        $objWriter = IOFactory::createWriter($phpWord, 'Word2007');
        
        $tempFile = tempnam(sys_get_temp_dir(), 'docx');
        $objWriter->save($tempFile);

        return response()->download($tempFile, $filename)->deleteFileAfterSend(true);
    }
}
