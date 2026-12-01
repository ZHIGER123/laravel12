<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Film;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ReviewFilmController extends Controller
{
    public function index(): View
    {
        return $this->listing();
    }

    public function film(Film $film): View
    {
        return $this->listing($film);
    }

    public function approved(Review $review): RedirectResponse
    {
        $review->update(['is_approved' => true]);

        return back()->with('status', 'Отзыв одобрен.');
    }

    public function destroy(Review $review): RedirectResponse
    {
        $review->delete();

        return back()->with('status', 'Отзыв удалён.');
    }

    private function listing(?Film $film = null): View
    {
        $reviews = Review::query()
            ->with([
                'film' => fn ($query) => $query->withTrashed(),
                'user' => fn ($query) => $query->withTrashed(),
            ])
            ->when($film, fn ($query) => $query->where('film_id', $film->getKey()))
            ->orderByDesc('created_at')
            ->paginate(20);

        return view('admin.reviews.index', compact('film', 'reviews'));
    }
}
