<?php

namespace App\Http\Controllers;

use App\Http\Requests\EditStatsRequest;
use App\Http\Resources\UserStatResource;
use App\Models\Film;
use App\Models\UserStat;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class GameController extends Controller
{
    public function getGameData(): JsonResponse
    {
        $films = collect(Film::inRandomOrder()->limit(5)->get());
        $correctFilm = $films->random();

        return response()->json([
            'films' => $films,
            'correctFilm' => $correctFilm
        ]);
    }

    public function getFrame(Film $film): BinaryFileResponse
    {
        $correctFilmFrame = Storage::disk('public')->path($film->path_to_film);
        return response()->file($correctFilmFrame);
    }

    public function getMovieDescription(Film $film): JsonResponse
    {
        $description = $film->short_description;

        return response()->json($description);
    }

    public function saveExperience(EditStatsRequest $request): JsonResponse
    {
        $data = $request->validated();
        $user = Auth::user();
        $experience = (int)$data['experience'];
        UserStat::query()->where('user_id', $user->id)->update(['experience' => $experience]);

        return response()->json([
            'experience' => $experience
        ]);
    }

    public function saveStreak(EditStatsRequest $request): JsonResponse
    {
        $data = $request->validated();
        $user = Auth::user();
        $winning_streak = $data['winning_streak'];

        UserStat::query()->where('user_id', $user->id)->update(['winning_streak' => $winning_streak]);

        return response()->json([
            'winning_streak' => $winning_streak
        ]);
    }

    public function saveLevel(EditStatsRequest $request): JsonResponse
    {
        $data = $request->validated();
        $user = Auth::user();
        $level = ceil((int)$data['experience'] / 1000);

        UserStat::query()->where('user_id', $user->id)->update(['level' => $level]);

        return response()->json([
            'level' => $level
        ]);
    }

    public function getStatistics(): JsonResponse
    {
        $user = Auth::user();

        $userId = $user->id;

        $userStats = UserStat::query()->where('user_id', $userId)->first();

        return response()->json([
            'message' => 'Statistics received',
            'stats' => new UserStatResource($userStats)
        ]);
    }

    public function removeStats(Request $request): void
    {
        $userId = Auth::user()->id;

        UserStat::query()->where('user_id', $userId)->update([
            'experience' => 0,
            'winning_streak' => 0,
            'level' => 0
        ]);

    }
}
