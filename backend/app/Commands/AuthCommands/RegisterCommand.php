<?php

namespace App\Commands\AuthCommands;


use App\DTO\AuthDTO;
use App\Http\Interfaces\CreateTokenInterface;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use App\Models\Avatar;

readonly class RegisterCommand
{
    const string DEFAULT_AVATAR = 'avatars/default.jpg';

    public function __construct(
        private CreateTokenInterface $token
    )
    {
    }

    public function register($data): AuthDTO
    {
        if (User::query()->where('email', $data['email'])->exists()) {
            return AuthDTO::failure('This email is taken');
        }

        $data['password'] = Hash::make($data['password']);

        $user = User::query()->create($data);

        $token = $this->token->createToken();

        $user->token = $token;

        $user->save();

        $userStat = $user->userStat()->create(
            [
                'level' => 0,
                'experience' => 0,
                'winning_streak' => 0
            ]
        );

//        $filepath = Storage::disk('public')->path(self::DEFAULT_AVATAR);
//
//        $avatar = $user->avatar()->create(['path_to_avatar' => $filepath]);

        Avatar::query()->create([
            'path_to_avatar' => self::DEFAULT_AVATAR,
            'user_id' => $user->id,
        ]);

        return AuthDTO::success($user, $token);
    }
}
