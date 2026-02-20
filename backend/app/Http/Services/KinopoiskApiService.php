<?php

namespace App\Http\Services;


use App\Http\Interfaces\KinopoiskApiServiceInterface;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class KinopoiskApiService implements KinopoiskApiServiceInterface
{
    public function getImage(string $movieName): ?string
    {
        $apiKey = config('services.api_service.key');
        $apiUrl = config('services.api_service.url');

        $responseFilmApi = Http::withHeaders([
            'X-API-KEY' => $apiKey,
            'Content-Type' => 'application/json'
        ])->get($apiUrl . '/v2.1/films/search-by-keyword', [
            'keyword' => $movieName
        ]);

        $filmId = $responseFilmApi->json()['films'][0]['filmId'];

        $responseImages = Http::withHeaders([
            'X-API-KEY' => $apiKey,
            'Content-Type' => 'application/json'
        ])->get("{$apiUrl}/v2.2/films/{$filmId}/images", ['type' => 'SCREENSHOT']);

        if ($responseImages->json()['total'] === 0) {
            return null;
        };

        $imagesCollect = collect($responseImages->json()['items']);

        $urlImages = $imagesCollect->pluck('previewUrl');

        $image = (Http::get($urlImages[0]))->body();

        return $image;
    }
    //TODO: сомневаюсь на счет того, что функция storageImage должна что либо возвращать. А как назвать эту функцию, если она выполняет 2 действия: возвращает имя файла, а также загружает картинку в хранилище
    public function storeAndGetPath($image): string
    {
        $path = 'films/' . Str::random(10) . '.jpg';
        Storage::disk('public')->put($path, $image);

        return $path;
    }
}
