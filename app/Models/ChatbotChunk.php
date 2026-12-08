<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChatbotChunk extends Model
{
    protected $fillable = [
        'company_id',
        'document_id',
        'chunk_index',
        'content',
        'embedding',
        'embedding_model',
        'embedding_dimensions',
    ];

    protected $casts = [
        'embedding' => 'array',
    ];

    public function document()
    {
        return $this->belongsTo(
            ChatbotDocument::class,
            'document_id'
        );
    }
}
