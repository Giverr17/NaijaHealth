<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use App\Models\User;

#[Fillable(['user_id', 'role', 'message'])]
class ChatbotMessage extends Model
{
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
