<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreFilmRequest;
use App\Http\Requests\XLSXFileRequest;
use Illuminate\Http\Request;
use App\Models\Film;
use Shuchkin\SimpleXLSX;

class AdminController extends Controller
{
    public function film(StoreFilmRequest $request)
    {
        $data = $request->validated();
        $file = $request->file('path_to_film');
        $filePath = $file->storeAs('films', $file->getClientOriginalName(), 'public');
        $film = Film::query()->create([
            //TODO: исправить на валидированные данные
            'name' => $data['name'],
            'difficult_id' => $data['difficult_id'],
            'path_to_film' => $filePath
        ]);

        return response()->json([
            'film' => $film
        ]);
    }

    public function xlsx(XLSXFileRequest $request)
    {

        $data = $request->validated();
        $file = $data['file'];
        $filePath = $file->getPathname();

        $xlsx = SimpleXLSX::parse($filePath);

        return response()->json([
            'films' => $xlsx->rows()
        ]);
    }
}
