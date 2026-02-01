<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAvatarRequest;
use App\Models\Avatar;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    //TODO: Разделил функцию на 2, спросить мнения наставника
    // TODO: Комментарий: Была удалена одна функция, которая и сохраняла с storage и загружала в бд. Нет уверенности на счет 'avatars/'
    public function uploadAvatar(StoreAvatarRequest $request)
    {
        $data = $request->validated();
        $file = $request->file('path_to_avatar');

        $user = Auth::user();
        $userID = $user->id;

        $path = 'avatars/' . $file->getClientOriginalName();

        Avatar::query()->create([
            'path_to_avatar' => $path,
            'user_id' => $userID
        ]);

        return response()->json([
            'path_to_avatar' => $path,
        ]);
    }

    public function storeAvatar(StoreAvatarRequest $request)
    {
        $data = $request->validated();
        $file = $request->file('path_to_avatar');
        $filePath = $file->storeAs('avatars', $file->getClientOriginalName(), 'public');

        return response()->json([
            'file' => $file,
            'filePath' => $filePath
        ]);
    }

    public function getAvatar(Request $request)
    {
        $userId = Auth::user()->id;
        $Avatar = Avatar::where('user_id', $userId)->latest()->first();
        $filepath = Storage::disk('public')->path($Avatar->path_to_avatar);
        return response()->file($filepath);
    }
}
