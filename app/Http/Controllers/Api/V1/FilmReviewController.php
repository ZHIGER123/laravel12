<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Film;
use Illuminate\Http\JsonResponse;

class FilmReviewController extends Controller
{
    public function index(string $filmId): JsonResponse
    {
        $film = Film::query()->find($filmId);
        if (! $film) {
            return response()->json(['message' => 'Film not found'], 404);
        }

        $reviews = $film->reviews()
            ->where('is_approved', true)
            ->with(['user' => fn ($query) => $query->withTrashed()])
            ->orderBy('id')
            ->get()
            ->map(fn ($review) => [
                'id' => $review->id,
                'user' => [
                    'id' => $review->user->id,
                    'fio' => $review->user->fio,
                ],
                'message' => $review->message,
                'created_at' => $this->isoTimestamp($review->created_at),
            ]);

        return response()->json(['reviews' => $reviews->values()]);
    }

    private function isoTimestamp(?\Illuminate\Support\Carbon $date): ?string
    {
        return $date?->copy()->utc()->format('Y-m-d\TH:i:s.v\Z');
    }
}
