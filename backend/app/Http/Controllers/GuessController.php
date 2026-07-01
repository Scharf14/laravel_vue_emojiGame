<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreGuessRequest;
use App\Models\Film;
use App\Models\Guess;
use App\Models\UserStat;
use Illuminate\Support\Facades\Auth;

class GuessController extends Controller
{
    public function storeGuess(StoreGuessRequest $request):void
    {
        $user = Auth::user();
        $userId = $user->id;

        $data = $request->validated();
        $userExp = UserStat::query()->where('user_id', '=', $userId)->value('experience');
        $diffId = Film::query()->where('id', '=', $data['films_id'])->first()->difficult_id;
        $guesses = Guess::query()->create([
            'difficults_id' => $diffId,
            'user_id' => $userId,
            'film_id' => $data['films_id'],
            'time_to_answer_ms' => $data['timeSpent'],
            'is_correct' => $data['is_correct'],
            'user_exp_at_moment' => $userExp,
        ]);
    }
}
