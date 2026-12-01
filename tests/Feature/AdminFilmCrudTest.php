<?php

use App\Models\Admin;
use App\Models\Category;
use App\Models\Country;
use App\Models\Film;
use App\Models\Rating;
use App\Models\Review;
use App\Models\User;

beforeEach(function () {
    $this->actingAs(Admin::factory()->create(), 'admin');
});

function adminFilmData(Country $country, string $name = 'Первый фильм'): array
{
    return [
        'name' => $name,
        'country_id' => $country->id,
        'duration' => 120,
        'year_of_issue' => 2024,
        'age' => 12,
        'link_img' => 'https://example.com/poster.jpg',
        'link_kinopoisk' => 'https://kinopoisk.ru/film/123/',
        'link_video' => 'https://example.com/watch/123',
    ];
}

it('creates, updates and soft deletes films', function () {
    $country = Country::factory()->create();

    $this->post(route('admin.films.store'), adminFilmData($country))
        ->assertRedirect(route('admin.films.index'));

    $film = Film::query()->where('name', 'Первый фильм')->firstOrFail();
    $this->put(route('admin.films.update', $film), adminFilmData($country, 'Обновлённый фильм'))
        ->assertRedirect(route('admin.films.index'));

    $this->assertDatabaseHas('films', ['id' => $film->id, 'name' => 'Обновлённый фильм']);
    $this->delete(route('admin.films.destroy', $film))->assertRedirect(route('admin.films.index'));
    $this->assertSoftDeleted('films', ['id' => $film->id]);
});

it('filters films by both country and genre', function () {
    $country = Country::factory()->create(['name' => 'Кыргызстан']);
    $otherCountry = Country::factory()->create(['name' => 'Казахстан']);
    $genre = Category::factory()->create(['name' => 'Драма']);
    $otherGenre = Category::factory()->create(['name' => 'Комедия']);
    $matchingFilm = Film::create(adminFilmData($country, 'Совпадение'));
    $countryMismatch = Film::create(adminFilmData($otherCountry, 'Другая страна'));
    $genreMismatch = Film::create(adminFilmData($country, 'Другой жанр'));
    $matchingFilm->categories()->attach($genre);
    $genreMismatch->categories()->attach($otherGenre);

    $response = $this->get(route('admin.films.index', [
        'country_id' => $country->id,
        'category_id' => $genre->id,
    ]));

    $response->assertOk()
        ->assertSee('Совпадение')
        ->assertDontSee('Другая страна')
        ->assertDontSee('Другой жанр');
    $this->assertSame(1, $response->viewData('films')->total());
});


it('retains active filters when navigating film pagination', function () {
    $country = Country::factory()->create();
    $genre = Category::factory()->create();

    foreach (range(1, 16) as $number) {
        $film = Film::create(adminFilmData($country, 'Фильм '.$number));
        $film->categories()->attach($genre);
    }

    $response = $this->get(route('admin.films.index', [
        'country_id' => $country->id,
        'category_id' => $genre->id,
    ]));

    $response->assertOk()
        ->assertSee('country_id='.$country->id, false)
        ->assertSee('category_id='.$genre->id, false);
    $this->assertSame(15, $response->viewData('films')->count());
});

it('opens a film detail page with its genres, reviews and ratings', function () {
    $country = Country::factory()->create(['name' => 'Кыргызстан']);
    $category = Category::factory()->create(['name' => 'Драма']);
    $film = Film::create(adminFilmData($country, 'Фильм с подробной карточкой'));
    $film->categories()->attach($category);
    $user = User::factory()->create(['fio' => 'Тестовый зритель']);
    Review::create([
        'film_id' => $film->id,
        'user_id' => $user->id,
        'message' => 'Отличный тестовый отзыв!',
        'is_approved' => true,
    ]);
    Rating::create(['film_id' => $film->id, 'user_id' => $user->id, 'ball' => 5]);

    $this->get(route('admin.films.index'))
        ->assertOk()
        ->assertSee(route('admin.films.show', $film), false);

    $this->get(route('admin.films.show', $film))
        ->assertOk()
        ->assertSee('Фильм с подробной карточкой')
        ->assertSee('Кыргызстан')
        ->assertSee('Драма')
        ->assertSee('Тестовый зритель')
        ->assertSee('Отличный тестовый отзыв!')
        ->assertSee('5 / 5')
        ->assertSee('Средняя оценка');
});
