<?php

namespace App\Services\TokenServices;

use App\Http\Interfaces\CreateTokenInterface;
use Illuminate\Support\Str;

class StrRandTokenService implements CreateTokenInterface
{
    public function createToken(): string
    {
        return Str::random(10);
    }
}
