<?php

namespace App\Http\Controllers;

use App\Http\Interfaces\KinopoiskApiServiceInterface;
use App\Http\Requests\StoreFilmRequest;
use App\Http\Requests\XLSXFileRequest;
use App\Models\Film;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Js;
use Illuminate\Support\Str;
use Shuchkin\SimpleXLSX;

class AdminController extends Controller
{
    public function __construct(private KinopoiskApiServiceInterface $apiService)
    {

    }

    public function film(StoreFilmRequest $request)
    {
        $data = $request->validated();
        $file = $request->file('path_to_film');
        $filePath = $file->storeAs('films', $file->getClientOriginalName(), 'public');
        $film = Film::query()->create([
            'name' => $data['name'],
            'difficult_id' => $data['difficult_id'],
            'path_to_film' => $filePath
        ]);

        return response()->json([
            'film' => $film
        ]);
    }

    public function xlsx(XLSXFileRequest $request): JsonResponse
    {
        $data = $request->validated();
        $file = $data['file'];
        $fileName = $file->getPathname();

        $xlsx = SimpleXLSX::parse($fileName)->rows();
        $xlsxCollect = collect($xlsx);

        $fields = array_flip(($xlsxCollect->shift()));
        $xlsxCollect->each(fn($item, $key) => $this->createMovieFromItem($item, $fields, $key));

        return response()->json(['message' => 'Movies uploaded to the database'], 200);
    }

    private function createMovieFromItem(array $item, array $fields, int $key): null|Film

    {
        $movieName = $item[$fields['name']];

        $image = $this->apiService->getImage($movieName);

        if ($image === null) {
            return null;
        };

        //TODO: выяснить, нужна ли поверка image по хешу чтобы не дублировать изображения в storage
        $path = $this->apiService->storeAndGetPath($image);

        return Film::query()->create([
            'name' => $item[$fields['name']],
            'short_description' => $item[$fields['short_description']],
            'year_of_production' => $item[$fields['year_of_production']],
            'rating' => $item[$fields['rating']],
            'genre' => $item[$fields['genre']],
            'country' => $item[$fields['country']],
            'path_to_film' => $path,
            'difficult_id' => $item[$fields['difficult_id']],
        ]);
    }
}
