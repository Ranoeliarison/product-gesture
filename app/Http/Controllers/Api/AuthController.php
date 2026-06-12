<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Resources\UserResource;
use App\Services\AuthService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function __construct(private readonly AuthService $authService) {}

    public function login(LoginRequest $request): JsonResponse
    {
        $credentials = $request->only('email', 'password');

        $user = $this->authService->checkTypeByEmail($credentials['email']);

        if (! $user) {
            return response()->json(['message' => 'Identifiants invalides.'], 401);
        }

        $guard = $user->type === 'admin' ? 'admin' : 'client';

        if (! Auth::guard($guard)->attempt($credentials)) {
            return response()->json(['message' => 'Identifiants invalides.'], 401);
        }

        $authenticatedUser = Auth::guard($guard)->user();
        $token = $authenticatedUser->createToken('api-token', [$user->type])->plainTextToken;

        return response()->json([
            'token' => $token,
            'user'  => new UserResource($authenticatedUser),
        ]);
    }

    public function register(RegisterRequest $request): JsonResponse
    {
        $user  = $this->authService->registerClient($request->validated());
        $token = $user->createToken('api-token', ['client'])->plainTextToken;

        return response()->json([
            'token' => $token,
            'user'  => new UserResource($user),
        ], 201);
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Déconnecté avec succès.']);
    }

    public function me(Request $request): JsonResponse
    {
        return response()->json(new UserResource($request->user()));
    }
}
