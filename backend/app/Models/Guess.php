<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Guess extends Model
{
    protected $fillable = ['created_at', 'difficults_id', 'user_id', 'film_id', 'time_to_answer_ms', 'is_correct', 'user_exp_at_moment', 'updated_at'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
