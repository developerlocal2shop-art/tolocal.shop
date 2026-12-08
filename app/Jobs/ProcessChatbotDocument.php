<?php

namespace App\Jobs;

use App\Models\ChatbotDocument;
use App\Models\ChatbotChunk;
use App\Services\OpenAIEmbeddingService;
use App\Services\PdfTextProcessingService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Throwable;

class ProcessChatbotDocument implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;
    public int $timeout = 300;
    protected int $batchSize = 50;

    public function __construct(
        public int $documentId
    ) {}

    public function handle(
        PdfTextProcessingService $pdfService,
        OpenAIEmbeddingService $embeddingService
    ): void {

        $document = ChatbotDocument::findOrFail(
            $this->documentId
        );

        $document->update([
            'status' => 'processing',
            'processing_error' => null,
        ]);

        try {

            // 1. Get private PDF path.
            $filePath = Storage::disk('chatbot')->path(
                $document->file_path
            );

            // 2. Extract PDF text.
            $text = $pdfService->extractText($filePath);

            // 3. Create text chunks.
            $chunks = $pdfService->createChunks($text);

            if (empty($chunks)) {
                throw new RuntimeException(
                    'No text chunks generated.'
                );
            }

            // Remove previous embeddings before reprocessing.
            $document->chunks()->delete();

            // 4. Process chunks in batches.
            foreach (array_chunk($chunks, $this->batchSize) as $batchIndex => $batch) {

                // Generate embeddings.
                $embeddings = $embeddingService->generateEmbeddings(
                    $batch
                );

                if (count($batch) !== count($embeddings)) {
                    throw new RuntimeException(
                        'Chunk and embedding count mismatch.'
                    );
                }

                $records = [];

                foreach ($batch as $index => $content) {

                    $records[] = [
                        'company_id' => $document->company_id,
                        'document_id' => $document->id,
                        'chunk_index' => (
                            $batchIndex * $this->batchSize
                        ) + $index,
                        'content' => $content,
                        'embedding' => json_encode(
                            $embeddings[$index],
                            JSON_THROW_ON_ERROR
                        ),
                        'embedding_model' => config(
                            'services.openai.embedding_model'
                        ),
                        'embedding_dimensions' => config(
                            'services.openai.embedding_dimensions'
                        ),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }

                // Save batch in MySQL.
                ChatbotChunk::insert($records);
            }

            // 5. Mark document as completed.
            $document->update([
                'status' => 'completed',
                'processing_error' => null,
            ]);

        } catch (Throwable $e) {

            $document->update([
                'status' => 'failed',
                'processing_error' => mb_substr(
                    $e->getMessage(),
                    0,
                    5000
                ),
            ]);

            report($e);

            throw $e;
        }
    }

    /**
     * Called when all retry attempts fail.
     */
    public function failed(?Throwable $exception): void
    {
        ChatbotDocument::where(
            'id',
            $this->documentId
        )->update([
            'status' => 'failed',
            'processing_error' => $exception
                ? mb_substr($exception->getMessage(), 0, 5000)
                : 'Document processing failed.',
        ]);
    }
}
