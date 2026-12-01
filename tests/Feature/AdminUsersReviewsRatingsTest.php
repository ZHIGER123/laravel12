<?php

use App\Models\Admin;
use App\Models\Country;
use App\Models\Film;
use App\Models\Rating;
use App\Models\Review;
use App\Models\User;

beforeEach(function () {
    $this->actingAs(Admin::factory()->create(), 'admin');
});

function moderationTestFilm(Country $country, string $name): Film
{
    return Film::create([
        'name' => $name,
        'country_id' => $country->id,
        'duration' => 100,
        'year_of_issue' => 2022,
        'age' => 12,
        'link_video' => 'https://example.com/watch',
    ]);
}

it('lists users, soft deletes them, and restores deleted users', function () {
    $user = User::factory()->create(['fio' => 'Тестовый пользователь']);

    $this->delete(route('admin.users.destroy', $user))
        ->assertRedirect(route('admin.users.index'));
    $this->assertSoftDeleted('users', ['id' => $user->id]);

    $this->get(route('admin.users.index'))
        ->assertOk()
        ->assertSee('Тестовый пользователь')
        ->assertSee('Удалён');

    $this->patch(route('admin.users.restore', $user->id))
        ->assertRedirect(route('admin.users.index'));
    $this->assertDatabaseHas('users', ['id' => $user->id, 'deleted_at' => null]);
});

it('lists all reviews and reviews for one film, approves and soft deletes reviews', function () {
    $country = Country::factory()->create();
    $firstFilm = moderationTestFilm($country, 'Первый фильм');
    $secondFilm = moderationTestFilm($country, 'Второй фильм');
    $user = User::factory()->create(['fio' => 'Автор отзыва']);
    $review = Review::create([
        'film_id' => $firstFilm->id,
        'user_id' => $user->id,
        'message' => 'Отзыв к первому фильму',
        'is_approved' => false,
    ]);
    Review::create([
        'film_id' => $secondFilm->id,
        'user_id' => $user->id,
        'message' => 'Отзыв ко второму фильму',
        'is_approved' => true,
    ]);

    $this->get(route('admin.reviews.index'))
        ->assertOk()
        ->assertSee('Отзыв к первому фильму')
        ->assertSee('Отзыв ко второму фильму');

    $this->get(route('admin.films.reviews.index', $firstFilm))
        ->assertOk()
        ->assertSee('Отзыв к первому фильму')
        ->assertDontSee('Отзыв ко второму фильму');

    $filmReviewsUrl = route('admin.films.reviews.index', $firstFilm);
    $this->from($filmReviewsUrl)
        ->patch(route('admin.reviews.approved', $review))
        ->assertRedirect($filmReviewsUrl);
    $this->assertDatabaseHas('reviews', ['id' => $review->id, 'is_approved' => true]);

    $this->from($filmReviewsUrl)
        ->delete(route('admin.reviews.destroy', $review))
        ->assertRedirect($filmReviewsUrl);
    $this->assertSoftDeleted('reviews', ['id' => $review->id]);
});

it('lists all ratings and ratings for one film and deletes a rating', function () {
    $country = Country::factory()->create();
    $firstFilm = moderationTestFilm($country, 'Первый фильм');
    $secondFilm = moderationTestFilm($country, 'Второй фильм');
    $user = User::factory()->create();
    $rating = Rating::create(['film_id' => $firstFilm->id, 'user_id' => $user->id, 'ball' => 8]);
    Rating::create(['film_id' => $secondFilm->id, 'user_id' => $user->id, 'ball' => 5]);

    $this->get(route('admin.ratings.index'))
        ->assertOk()
        ->assertSee('Первый фильм')
        ->assertSee('Второй фильм');

    $this->get(route('admin.films.ratings.index', $firstFilm))
        ->assertOk()
        ->assertSee('Первый фильм')
        ->assertDontSee('Второй фильм');

    $this->from(route('admin.films.ratings.index', $firstFilm))
        ->delete(route('admin.ratings.destroy', $rating))
        ->assertRedirect(route('admin.films.ratings.index', $firstFilm));
    $this->assertDatabaseMissing('ratings', ['id' => $rating->id]);
});
