<?php

namespace App\DTO;
use App\Models\User;

readonly class AuthDTO
{

    public function __construct(
        public bool    $success,
        public ?User   $user,
        public ?string $token,
        public ?string $errormessage
    )
    {
    }

    public static function success(User $user, $token): AuthDTO
    {
        return new self(true, $user, $token, null);
    }

    public static function failure($errorMessage): AuthDTO
    {
        return new self(false, null, null, $errorMessage);
    }
}
