<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;
// use Spatie\PdfToText\Pdf; // Future integration

class ExtractionService
{
    public function extractText(string $filePath): string
    {
        // MVP: Manual text input or simple mock extraction
        // In real app: Use OCR (Google Vision, AWS Textract) or PDF parsers
        
        return "Mock extracted text from file: " . basename($filePath);
    }
}
