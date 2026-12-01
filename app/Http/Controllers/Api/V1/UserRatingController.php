<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Film;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;

class UserRatingController extends Controller
{
    public function store(Request $request, string $userId): JsonResponse
    {
        $user = $this->resolveOwnUser($request, $userId);
        if ($user instanceof JsonResponse) {
            return $user;
        }

        $data = $request->validate([
            'film_id' => ['required', 'integer', Rule::exists('films', 'id')->whereNull('deleted_at')],
            'ball' => ['required', 'integer', 'min:1', 'max:5'],
        ]);

        if ($user->ratings()->where('film_id', $data['film_id'])->exists()) {
            return response()->json([
                'status' => 'invalid',
                'message' => 'Score exist',
            ], 401);
        }

        $rating = $user->ratings()->create([
            'film_id' => $data['film_id'],
            'ball' => $data['ball'],
        ]);
        $film = Film::query()->findOrFail($data['film_id']);

        return response()->json([
            'id' => $rating->id,
            'film' => ['id' => $film->id, 'name' => $film->name],
            'score' => $rating->ball,
            'created_at' => $this->isoTimestamp($rating->created_at),
        ], 201);
    }

    public function index(Request $request, string $userId): JsonResponse
    {
        $user = $this->resolveOwnUser($request, $userId);
        if ($user instanceof JsonResponse) {
            return $user;
        }

        $ratings = $user->ratings()
            ->with(['film' => fn ($query) => $query->withTrashed()])
            ->orderBy('id')
            ->get()
            ->map(fn ($rating) => [
                'id' => $rating->id,
                'film' => [
                    'id' => $rating->film->id,
                    'name' => $rating->film->name,
                ],
                'score' => $rating->ball,
                'created_at' => $this->isoTimestamp($rating->created_at),
            ]);

        return response()->json(['ratings' => $ratings->values()]);
    }

    public function destroy(Request $request, string $userId, string $ratingId): Response|JsonResponse
    {
        $user = $this->resolveOwnUser($request, $userId);
        if ($user instanceof JsonResponse) {
            return $user;
        }

        $rating = $user->ratings()->whereKey($ratingId)->first();
        if (! $rating) {
            return response()->json(['message' => 'Rating not found'], 404);
        }

        $rating->delete();

        return response()->noContent();
    }

    private function resolveOwnUser(Request $request, string $userId): User|JsonResponse
    {
        $user = User::query()->find($userId);
        if (! $user || (string) $user->getKey() !== (string) $request->user()->getAuthIdentifier()) {
            return response()->json(['message' => 'User not found'], 404);
        }

        return $user;
    }

    private function isoTimestamp(?\Illuminate\Support\Carbon $date): ?string
    {
        return $date?->copy()->utc()->format('Y-m-d\TH:i:s.v\Z');
    }
}
