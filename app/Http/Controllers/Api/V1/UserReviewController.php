<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Film;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;

class UserReviewController extends Controller
{
    public function store(Request $request, string $userId): JsonResponse
    {
        $user = $this->resolveOwnUser($request, $userId);
        if ($user instanceof JsonResponse) {
            return $user;
        }

        $data = $request->validate([
            'film_id' => ['required', 'integer', Rule::exists('films', 'id')->whereNull('deleted_at')],
            'message' => ['required', 'string', 'min:4', 'max:1024'],
        ]);

        $review = $user->reviews()->create([
            'film_id' => $data['film_id'],
            'message' => $data['message'],
            'is_approved' => false,
        ]);
        $film = Film::query()->findOrFail($data['film_id']);

        return response()->json([
            'id' => $review->id,
            'film' => ['id' => $film->id, 'name' => $film->name],
            'message' => $review->message,
            'is_approved' => (int) $review->is_approved,
            'created_at' => $this->isoTimestamp($review->created_at),
        ], 201);
    }

    public function index(Request $request, string $userId): JsonResponse
    {
        $user = $this->resolveOwnUser($request, $userId);
        if ($user instanceof JsonResponse) {
            return $user;
        }

        $reviews = $user->reviews()
            ->with(['film' => fn ($query) => $query->withTrashed()])
            ->orderBy('id')
            ->get()
            ->map(fn ($review) => [
                'id' => $review->id,
                'film' => [
                    'id' => $review->film->id,
                    'name' => $review->film->name,
                ],
                'message' => $review->message,
                'is_approved' => (int) $review->is_approved,
                'created_at' => $this->isoTimestamp($review->created_at),
            ]);

        return response()->json(['reviews' => $reviews->values()]);
    }

    public function destroy(Request $request, string $userId, string $reviewId): Response|JsonResponse
    {
        $user = $this->resolveOwnUser($request, $userId);
        if ($user instanceof JsonResponse) {
            return $user;
        }

        $review = $user->reviews()->whereKey($reviewId)->first();
        if (! $review) {
            return response()->json(['message' => 'Review not found'], 404);
        }

        $review->delete();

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
