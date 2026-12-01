<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Film;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CategoryFilmController extends Controller
{
    public function index(Film $film): View
    {
        $categories = $film->categories()->orderBy('categories.name')->paginate(15);

        return view('admin.category-films.index', compact('film', 'categories'));
    }

    public function create(Film $film): View
    {
        $categories = Category::query()
            ->whereDoesntHave('films', fn ($query) => $query->whereKey($film->getKey()))
            ->orderBy('name')
            ->get();

        return view('admin.category-films.form', compact('film', 'categories'));
    }

    public function store(Request $request, Film $film): RedirectResponse
    {
        $data = $request->validate([
            'category_id' => [
                'required',
                'integer',
                Rule::exists('categories', 'id')->whereNull('deleted_at'),
                Rule::unique('category_films', 'category_id')->where('film_id', $film->getKey()),
            ],
        ]);

        $film->categories()->syncWithoutDetaching([$data['category_id']]);

        return to_route('admin.films.categories.index', $film)->with('status', 'Жанр добавлен к фильму.');
    }

    public function destroy(Film $film, Category $category): RedirectResponse
    {
        abort_unless($film->categories()->whereKey($category->getKey())->exists(), 404);

        $film->categories()->detach($category->getKey());

        return to_route('admin.films.categories.index', $film)->with('status', 'Жанр удалён у фильма.');
    }
}
