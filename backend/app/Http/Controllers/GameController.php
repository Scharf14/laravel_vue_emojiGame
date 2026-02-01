<?php

namespace App\Http\Controllers;

use App\Http\Requests\EditStatsRequest;
use App\Http\Resources\UserStatResource;
use App\Models\Film;
use App\Models\UserStat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class GameController extends Controller
{
    public function getGameData()
    {
        $films = collect(Film::inRandomOrder()->limit(5)->get());
        $correctFilm = $films->random();
        $correctFilmId = $correctFilm->id;

        //TODO: Заменил методы массивов на методы коллекций, спросить мнения наставника
//        foreach ($films as $film) {
//            $film->is_correct = ($film->id === $correctFilmId);
//        }

        $films->each(function ($film) use ($correctFilmId) {
            $film->is_correct = ($film->id === $correctFilmId);
        });

        return response()->json([
            'films' => $films,
        ]);
    }

    public function getFrame(Film $film)
    {
        $correctFilmFrame = Storage::disk('public')->path($film->path_to_film);
        return response()->file($correctFilmFrame);
    }

    //TODO: написать валидацию. К каждой характеристике написать отдельную функцию.
    public function saveStatistics(EditStatsRequest $request)
    {
        $data = $request->validated();
        $userId = Auth::user()->id;

        $experience = $data['experience'];
        $winning_streak = $data['winning_streak'];
        $level = $data['level'];

        if ($experience !== null) {
            UserStat::where('user_id', $userId)->update(['experience' => $experience]);
        }
        if ($winning_streak !== null) {
            UserStat::where('user_id', $userId)->update(['winning_streak' => $winning_streak]);
        }

        if ($level !== null) {
            UserStat::where('user_id', $userId)->update(['level' => $level]);
        }


        return response()->json([
            'experience' => $experience,
            'winning_streak' => $winning_streak,
            'level' => $level,
            'message' => 'ответ пришел'
        ]);
    }

    //TODO: Использовал ресурсы, спросить мнения наставника
    public function getStatistics()
    {
        $user = Auth::user();

        $userId = $user->id;

        $userStats = UserStat::where('user_id', $userId)->first();

        return response()->json([
            'message' => 'Statistics received',
            'stats' => new UserStatResource($userStats)
        ]);
    }

    public function removeStats(Request $request)
    {
        $userId = Auth::user()->id;

        UserStat::where('user_id', $userId)->update([
            'experience' => 0,
            'winning_streak' => 0,
            'level' => 0
        ]);

    }
}
