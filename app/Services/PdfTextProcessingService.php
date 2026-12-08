<?php

namespace App\Services;

use Smalot\PdfParser\Parser;
use RuntimeException;

class PdfTextProcessingService
{
    /**
     * Extract text from PDF.
     */
    public function extractText(string $filePath): string
    {
        if (!file_exists($filePath)) {
            throw new RuntimeException(
                'PDF file not found.'
            );
        }

        $parser = new Parser();

        $pdf = $parser->parseFile($filePath);

        $text = $pdf->getText();

        // Normalize whitespace.
        $text = preg_replace('/[ \t]+/', ' ', $text);

        $text = preg_replace('/\r\n|\r/', "\n", $text);

        $text = preg_replace('/\n{3,}/', "\n\n", $text);

        $text = trim($text);

        if (mb_strlen($text) < 20) {
            throw new RuntimeException(
                'No readable text found in PDF. ' .
                'The PDF may be scanned or image-based.'
            );
        }

        return $text;
    }

    /**
     * Divide text into manageable chunks.
     *
     * Approximately 350 words per chunk
     * with 50 words overlap.
     */
    public function createChunks(
        string $text,
        int $chunkSize = 350,
        int $overlap = 50
    ): array {

        if ($overlap >= $chunkSize) {
            throw new RuntimeException(
                'Chunk overlap must be smaller than chunk size.'
            );
        }

        $words = preg_split(
            '/\s+/u',
            trim($text),
            -1,
            PREG_SPLIT_NO_EMPTY
        );

        if (empty($words)) {
            return [];
        }

        $chunks = [];

        $totalWords = count($words);

        $step = $chunkSize - $overlap;

        for (
            $start = 0;
            $start < $totalWords;
            $start += $step
        ) {

            $chunkWords = array_slice(
                $words,
                $start,
                $chunkSize
            );

            $content = trim(
                implode(' ', $chunkWords)
            );

            if ($content !== '') {
                $chunks[] = $content;
            }
        }

        return $chunks;
    }
}
