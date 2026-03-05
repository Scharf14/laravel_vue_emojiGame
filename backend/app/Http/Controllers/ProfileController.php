<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAvatarRequest;
use App\Models\Avatar;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ProfileController extends Controller
{
    const string AVATARS_DIR = 'avatars/';

    public function uploadAvatar(StoreAvatarRequest $request): JsonResponse
    {
        $data = $request->validated();
        $file = $request->file('path_to_avatar');

        $user = Auth::user();
        $userID = $user->id;

        $path = self::AVATARS_DIR . $file->getClientOriginalName();

        Avatar::query()->create([
            'path_to_avatar' => $path,
            'user_id' => $userID
        ]);

        return response()->json([
            'path_to_avatar' => $path,
        ]);
    }

    public function storeAvatar(StoreAvatarRequest $request): JsonResponse
    {
        $data = $request->validated();
        $file = $request->file('path_to_avatar');
        $filePath = $file->storeAs('avatars', $file->getClientOriginalName(), 'public');

        return response()->json([
            'file' => $file,
            'filePath' => $filePath
        ]);
    }

    public function getAvatar(Request $request): BinaryFileResponse
    {
        $userId = Auth::user()->id;
        $avatar = Avatar::query()->where('user_id', $userId)->orderBy('created_at', 'desc')->first();
        $filepath = Storage::disk('public')->path($avatar->path_to_avatar);
        return response()->file($filepath);
    }
}
