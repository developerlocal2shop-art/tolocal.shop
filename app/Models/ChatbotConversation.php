<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChatbotConversation extends Model
{
    protected $fillable = [
        'company_id',
        'visitor_id',
        'session_id',
    ];

    public function messages()
    {
        return $this->hasMany(
            ChatbotMessage::class,
            'conversation_id'
        );
    }
}
