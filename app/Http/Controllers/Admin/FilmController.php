<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Country;
use App\Models\Film;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class FilmController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'country_id' => ['nullable', 'integer', Rule::exists('countries', 'id')],
            'category_id' => ['nullable', 'integer', Rule::exists('categories', 'id')->whereNull('deleted_at')],
        ]);

        $films = Film::query()
            ->with(['country', 'categories'])
            ->withCount('categories')
            ->when($filters['country_id'] ?? null, fn ($query, $countryId) => $query->where('country_id', $countryId))
            ->when($filters['category_id'] ?? null, fn ($query, $categoryId) => $query->whereHas(
                'categories',
                fn ($categoryQuery) => $categoryQuery->whereKey($categoryId),
            ))
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('admin.films.index', [
            'films' => $films,
            'countries' => Country::query()->orderBy('name')->get(),
            'categories' => Category::query()->orderBy('name')->get(),
            'filters' => $filters,
        ]);
    }

    public function show(Film $film): View
    {
        $film->load([
            'country',
            'categories',
            'reviews' => fn ($query) => $query
                ->withTrashed()
                ->with(['user' => fn ($userQuery) => $userQuery->withTrashed()])
                ->orderByDesc('created_at'),
            'ratings' => fn ($query) => $query
                ->with(['user' => fn ($userQuery) => $userQuery->withTrashed()])
                ->orderByDesc('created_at'),
        ]);

        $activeReviews = $film->reviews->whereNull('deleted_at');

        return view('admin.films.show', [
            'film' => $film,
            'ratingAverage' => $film->ratings->avg('ball'),
            'reviewCount' => $activeReviews->count(),
            'approvedReviewCount' => $activeReviews->where('is_approved', true)->count(),
        ]);
    }

    public function create(): View
    {
        return view('admin.films.form', [
            'film' => new Film(),
            'countries' => Country::query()->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Film::create($this->validatedData($request));

        return to_route('admin.films.index')->with('status', 'Фильм добавлен.');
    }

    public function edit(Film $film): View
    {
        return view('admin.films.form', [
            'film' => $film,
            'countries' => Country::query()->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Film $film): RedirectResponse
    {
        $film->update($this->validatedData($request));

        return to_route('admin.films.index')->with('status', 'Фильм обновлён.');
    }

    public function destroy(Film $film): RedirectResponse
    {
        $film->delete();

        return to_route('admin.films.index')->with('status', 'Фильм удалён.');
    }

    private function validatedData(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'country_id' => ['required', 'integer', Rule::exists('countries', 'id')],
            'duration' => ['required', 'integer', 'min:1', 'max:65535'],
            'year_of_issue' => ['required', 'integer', 'min:1901', 'max:2155'],
            'age' => ['required', 'integer', 'min:0', 'max:255'],
            'link_img' => ['nullable', 'url', 'max:255'],
            'link_kinopoisk' => ['nullable', 'url', 'max:255'],
            'link_video' => ['required', 'url', 'max:255'],
        ]);
    }
}
