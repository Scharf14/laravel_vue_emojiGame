<?php

namespace App\Commands\AuthCommands;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class LogoutCommand
{

    public function logout(): array
    {
        $user = Auth::user();

        if ($user) {
            $user->update(['token' => null]);
            return [
                'flag' => true,
                'message' => 'you have logout successfully'
            ];
        }
        //TODO случай, если токена нет, срабатывает посредник
        return [
            'flag' => false,
            'message' => "You can't log out"
        ];

    }
}
