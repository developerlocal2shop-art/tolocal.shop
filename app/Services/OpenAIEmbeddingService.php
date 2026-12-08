<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class OpenAIEmbeddingService
{
    protected string $model;

    protected int $dimensions;

    public function __construct()
    {
        $this->model = config(
            'services.openai.embedding_model'
        );

        $this->dimensions = config(
            'services.openai.embedding_dimensions'
        );

        if (!config('services.openai.api_key')) {
            throw new RuntimeException(
                'OpenAI API key is missing.'
            );
        }
    }

    /**
     * Generate embeddings for multiple text chunks.
     */
    public function generateEmbeddings(array $texts): array
    {
        if (empty($texts)) {
            return [];
        }

        $response = Http::withToken(
            config('services.openai.api_key')
        )
        ->acceptJson()
        ->timeout(120)
        ->retry(3, 1000)
        ->post(
            'https://api.openai.com/v1/embeddings',
            [
                'model' => $this->model,
                'input' => array_values($texts),
                'dimensions' => $this->dimensions,
                'encoding_format' => 'float',
            ]
        );

        if ($response->failed()) {
            throw new RuntimeException(
                'OpenAI embedding error: '.
                $response->body()
            );
        }

        $embeddings = $response->json('data', []);

        if (count($embeddings) !== count($texts)) {
            throw new RuntimeException(
                'Embedding response count mismatch.'
            );
        }

        // Preserve original input order.
        usort($embeddings, function ($a, $b) {
            return $a['index'] <=> $b['index'];
        });

        return array_map(
            fn ($item) => $item['embedding'],
            $embeddings
        );
    }
}
