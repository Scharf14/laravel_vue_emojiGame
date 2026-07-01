<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\Guess;
class StoreGuessRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'is_correct' => ['boolean'],
            'timeSpent' => ['Integer:strict'],
            'films_id' => ['Integer:strict']
        ];
    }
}
