<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * Registration
     *
     * @param RegisterRequest $request
     * @return JsonResponse
     */
    public function signup(RegisterRequest $request): JsonResponse
    {
        User::query()->create([
                'client' => getClientName()
            ] + $request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Registration successful'
        ], 201);
    }

    /**
     * Auth
     *
     * @param LoginRequest $request
     * @return JsonResponse
     */
    public function login(LoginRequest $request): JsonResponse
    {
        $user = User::query()->where([
            'client' => getClientName(),
            'email' => $request->input('email')
        ])->first();

        if ($user && Hash::check($request->input('password'), $user->password)) {
            auth()->login($user);

            $user = Auth::user();
            $user->tokens()->delete();
            $token = $user->createToken("Token: auth_token");

            return response()->json([
                'status' => true,
                'token' => $token->plainTextToken,
                'user_name' => $user['name'],
            ]);
        }

        return response()->json([
            'message' => 'Wrong email or password',
        ], 422);
    }

    /**
     * Logout
     *
     * @param Request $request
     * @return Response
     */
    public function logout(Request $request): Response
    {
        $request->user()->currentAccessToken()->delete();
        return response()->noContent();
    }
}
