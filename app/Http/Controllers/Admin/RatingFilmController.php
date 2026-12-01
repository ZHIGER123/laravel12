<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Film;
use App\Models\Rating;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class RatingFilmController extends Controller
{
    public function index(): View
    {
        return $this->listing();
    }

    public function film(Film $film): View
    {
        return $this->listing($film);
    }

    public function destroy(Rating $rating): RedirectResponse
    {
        $rating->delete();

        return back()->with('status', 'Оценка удалена.');
    }

    private function listing(?Film $film = null): View
    {
        $ratings = Rating::query()
            ->with([
                'film' => fn ($query) => $query->withTrashed(),
                'user' => fn ($query) => $query->withTrashed(),
            ])
            ->when($film, fn ($query) => $query->where('film_id', $film->getKey()))
            ->orderByDesc('created_at')
            ->paginate(20);

        return view('admin.ratings.index', compact('film', 'ratings'));
    }
}
