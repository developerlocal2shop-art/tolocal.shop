<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChatbotCompanySetting extends Model
{
    protected $fillable = [
        'company_id',
        'chatbot_enabled',
    ];

    protected $casts = [
        'chatbot_enabled' => 'boolean',
    ];
}
