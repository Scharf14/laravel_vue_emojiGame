<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserStatResource extends JsonResource
{
    public static $wrap = 'stats';

    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'level' => $this->level,
            'winning_streak' => $this->winning_streak,
            'experience' => $this->experience,
        ];
    }
}
