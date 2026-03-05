<?php

namespace App\Services;

use App\Commands\AuthCommands\LoginCommand;
use App\Commands\AuthCommands\LogoutCommand;
use App\Commands\AuthCommands\RegisterCommand;
use App\DTO\AuthDTO;
use Illuminate\Http\JsonResponse;

readonly class AuthService
{
    public function __construct(
        private LoginCommand    $loginCommand,
        private RegisterCommand $registerCommand,
        private LogoutCommand   $logoutCommand
    )
    {
    }

    public function register($data): AuthDTO
    {
        return $this->registerCommand->register($data);
    }

    public function login($data): AuthDTO
    {
        return $this->loginCommand->login($data);
    }

    public function logout(): array
    {
        return $this->logoutCommand->logout();
    }


}
