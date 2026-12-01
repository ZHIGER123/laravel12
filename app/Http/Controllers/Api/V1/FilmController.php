<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Film;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class FilmController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'page' => ['sometimes', 'integer', 'min:1'],
            'size' => ['sometimes', 'integer', 'min:1'],
            'sortBy' => ['sometimes', Rule::in(['name', 'year', 'rating'])],
            'sortDir' => ['sometimes', Rule::in(['asc', 'desc'])],
            'category' => ['sometimes', 'integer', 'min:0'],
            'country' => ['sometimes', 'integer', 'min:0'],
            'search' => ['sometimes', 'nullable', 'string'],
        ]);

        $page = (int) ($filters['page'] ?? 1);
        $requestedSize = (int) ($filters['size'] ?? 10);
        $sortBy = $filters['sortBy'] ?? 'name';
        $sortDir = $filters['sortDir'] ?? 'asc';
        $categoryId = (int) ($filters['category'] ?? 0);
        $countryId = (int) ($filters['country'] ?? 0);

        $query = Film::query()
            ->with(['country', 'categories'])
            ->withCount('reviews')
            ->withAvg('ratings', 'ball')
            ->when($categoryId > 0, fn ($films) => $films->whereHas(
                'categories',
                fn ($categories) => $categories->whereKey($categoryId),
            ))
            ->when($countryId > 0, fn ($films) => $films->where('country_id', $countryId))
            ->when(($filters['search'] ?? '') !== '', fn ($films) => $films->where(
                'name',
                'like',
                '%'.$filters['search'].'%',
            ));

        $sortColumn = match ($sortBy) {
            'year' => 'year_of_issue',
            'rating' => 'ratings_avg_ball',
            default => 'name',
        };

        $films = $query
            ->orderBy($sortColumn, $sortDir)
            ->orderBy('id', $sortDir)
            ->paginate($requestedSize, ['films.*'], 'page', $page);

        return response()->json([
            'page' => $page,
            'size' => $films->count(),
            'total' => $films->total(),
            'films' => $films->getCollection()->map(fn (Film $film) => $this->serializeFilm($film))->values(),
        ]);
    }

    public function show(string $id): JsonResponse
    {
        $film = Film::query()
            ->with(['country', 'categories'])
            ->withCount('reviews')
            ->withAvg('ratings', 'ball')
            ->find($id);

        if (! $film) {
            return response()->json(['message' => 'Film not found'], 404);
        }

        return response()->json($this->serializeFilm($film));
    }

    private function serializeFilm(Film $film): array
    {
        return [
            'id' => $film->id,
            'name' => $film->name,
            'duration' => $film->duration,
            'year_of_issue' => $film->year_of_issue,
            'age' => $film->age,
            'link_img' => $film->link_img,
            'link_kinopoisk' => $film->link_kinopoisk,
            'link_video' => $film->link_video,
            'created_at' => $this->isoTimestamp($film->created_at),
            'country' => [
                'id' => $film->country->id,
                'name' => $film->country->name,
            ],
            'categories' => $film->categories
                ->sortBy('id')
                ->map(fn (Category $category) => [
                    'id' => $category->id,
                    'name' => $category->name,
                ])
                ->values(),
            'ratingAvg' => $film->ratings_avg_ball === null ? null : (float) $film->ratings_avg_ball,
            'reviewCount' => (int) $film->reviews_count,
        ];
    }

    private function isoTimestamp(?\Illuminate\Support\Carbon $date): ?string
    {
        return $date?->copy()->utc()->format('Y-m-d\TH:i:s.v\Z');
    }
}
