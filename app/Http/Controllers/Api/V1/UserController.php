<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function show(Request $request, string $id): JsonResponse
    {
        $user = User::query()->with('gender')->find($id);
        if (! $user || (string) $user->getKey() !== (string) $request->user()->getAuthIdentifier()) {
            return response()->json(['message' => 'User not found'], 404);
        }

        return response()->json([
            'id' => $user->id,
            'fio' => $user->fio,
            'email' => $user->email,
            'birthday' => $user->birthday?->format('Y-m-d'),
            'gender' => [
                'id' => $user->gender->id,
                'name' => $user->gender->name,
            ],
            'reviewCount' => $user->reviews()->count(),
            'ratingCount' => $user->ratings()->count(),
        ]);
    }

    public function update(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();
        $data = $request->validate([
            'fio' => ['required', 'string', 'min:2', 'max:150'],
            'email' => [
                'required', 'string', 'email', 'min:4', 'max:50',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'birthday' => ['required', 'date'],
            'gender_id' => ['required', 'integer', Rule::exists('genders', 'id')],
        ]);

        $user->update($data);

        return response()->json(['status' => 'success']);
    }

    public function destroy(Request $request): Response
    {
        /** @var User $user */
        $user = $request->user();
        $user->tokens()->delete();
        $user->delete();

        return response()->noContent();
    }
}
