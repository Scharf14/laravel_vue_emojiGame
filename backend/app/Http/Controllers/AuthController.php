<?php

namespace App\Http\Controllers;

use App\Http\Requests\AuthUserRequest;
use App\Http\Requests\RegisterUserRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use App\Services\AuthService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Response;

class AuthController extends Controller
{
    public function register(RegisterUserRequest $request, AuthService $authService): JsonResponse
    {
        $data = $request->validated();

        $register = $authService->register($data);

        if ($register->success === true) {
            return response()->json([
                'user' => new UserResource($register->user),
                'token' => $register->token,
            ], 201);
        } else {
            return response()->json([
                'message' => $register->errormessage
            ], 422);
        }
    }

    public function login(AuthUserRequest $request, AuthService $authService): JsonResponse
    {
        $data = $request->validated();

        $login = $authService->login($data);

        if ($login->success === true) {
            return response()->json([
                'user' => new UserResource($login->user),
                'token' => $login->token,
            ], 200);
        } else {
            return response()->json([
                'message' => $login->errormessage
            ], 400);
        }
    }

    public function logout(AuthService $authService): JsonResponse
    {
        $logout = $authService->logout();

        if ($logout['flag'] === true) {
            return response()->json([
                'message' => $logout['message']
            ], 200);
        }

        return response()->json([
            'message' => $logout['message']
        ]);
    }

}
