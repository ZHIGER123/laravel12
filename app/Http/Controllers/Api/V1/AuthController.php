<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AuthController extends Controller
{
    public function signup(Request $request): JsonResponse
    {
        $data = $request->validate([
            'fio' => ['required', 'string', 'min:2', 'max:150'],
            'email' => ['required', 'string', 'email', 'min:4', 'max:50', Rule::unique('users', 'email')],
            'password' => ['required', 'string', 'min:6', 'max:65536'],
            'birthday' => ['required', 'date'],
            'gender_id' => ['required', 'integer', Rule::exists('genders', 'id')],
        ]);

        $user = User::create($data);

        return response()->json($this->authResponse($user), 201);
    }

    public function signin(Request $request): JsonResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'string', 'email', 'min:4', 'max:50'],
            'password' => ['required', 'string', 'min:6', 'max:65536'],
        ]);

        $user = User::query()->where('email', $credentials['email'])->first();
        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            return response()->json([
                'status' => 'invalid',
                'message' => 'Wrong email or password',
            ], 401);
        }

        return response()->json($this->authResponse($user));
    }

    public function signout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()?->delete();

        return response()->json(['status' => 'success']);
    }

    private function authResponse(User $user): array
    {
        return [
            'status' => 'success',
            'token' => $user->createToken('api-session')->plainTextToken,
            'id' => $user->id,
            'fio' => $user->fio,
        ];
    }
}
