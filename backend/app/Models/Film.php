<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class Film extends Model
{
    protected $fillable = [
        'name',
        'path_to_film',
        'difficult_id',
        'short_description',
        'year_of_production',
        'rating',
        'genre',
        'country',
        'original_name'
    ];
}
