<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class ChatbotDocument extends Model
{
    protected $fillable = [
        'company_id',
        'title',
        'original_name',
        'file_path',
        'status',
        'processing_error',
        'file_size',
    ];

    public function chunks()
    {
        return $this->hasMany(
            ChatbotChunk::class,
            'document_id'
        );
    }
}
