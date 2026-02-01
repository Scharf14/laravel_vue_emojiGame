<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreFilmRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }


    public function rules(): array
    {
        return [
            'name' => ['string', 'unique:films,name', 'required'],
            'difficult_id' => ['string', 'required'],
            'path_to_film' => ['image', 'required', 'mimes:jpeg,png,jpg,gif|max:2048']
        ];
    }
}
