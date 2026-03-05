<?php

namespace App\Commands\AuthCommands;

use App\DTO\AuthDTO;
use App\Http\Interfaces\CreateTokenInterface;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class LoginCommand
{
    public function __construct(private CreateTokenInterface $createTokenService)
    {
        $this->createTokenService = $createTokenService;
    }

    public function login($data): AuthDTO
    {
        $user = User::query()->where('email', $data['email'])->first();

        if (!$user || !Hash::check($data['password'], $user->password)) {
            return AuthDTO::failure('the user does not exist');
        }

        $token = $this->createTokenService->createToken();
        $user->token = $token;
        $user->save();

        return AuthDTO::success($user, $token);
    }
}
