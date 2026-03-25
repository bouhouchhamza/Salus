<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Symptom extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'severe',
        'description',
        'date_recorded',
        'notes',
    ];

    public function belongToUser(){
       return $this->belongToUser();
    }
}
