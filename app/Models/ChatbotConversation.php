<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ChatbotConversation extends Model
{
    protected $fillable = [
        'name',
        'mobile',
        'email',
        'current_step',
    ];

    public function messages(): HasMany
    {
        return $this->hasMany(ChatbotMessage::class);
    }
}
