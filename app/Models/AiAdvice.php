<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class AiAdvice extends Model
{
    protected $fillable = [
        'user_id',
        'advice',
        'generated_at',
    ];

    protected $table = "ai_advices";
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
