<?php

namespace App\Services\TokenServices;

use App\Http\Interfaces\CreateTokenInterface;
use Illuminate\Support\Str;

class UuidTokenService implements CreateTokenInterface
{
    public function createToken(): string
    {
        return Str::uuid();
    }
}
