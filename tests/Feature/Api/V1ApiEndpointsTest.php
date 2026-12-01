<?php

use App\Models\Category;
use App\Models\Country;
use App\Models\Film;
use App\Models\Gender;
use App\Models\Rating;
use App\Models\Review;
use App\Models\User;

function apiSpecFilm(Country $country, string $name, int $year = 2022): Film
{
    return Film::create([
        'name' => $name,
        'country_id' => $country->id,
        'duration' => 110,
        'year_of_issue' => $year,
        'age' => 12,
        'link_img' => null,
        'link_kinopoisk' => null,
        'link_video' => 'https://example.com/watch',
    ]);
}

function apiSpecToken(User $user): string
{
    return $user->createToken('feature-test')->plainTextToken;
}

it('lists films with search, filters, pagination, aggregates and requested sorting', function () {
    $country = Country::factory()->create(['name' => 'Кыргызстан']);
    $genre = Category::create(['name' => 'Драма']);
    $first = apiSpecFilm($country, 'Mirror Alpha', 2020);
    $second = apiSpecFilm($country, 'Mirror Beta', 2024);
    $excludedCountry = apiSpecFilm(Country::factory()->create(), 'Mirror Excluded');
    $first->categories()->attach($genre);
    $second->categories()->attach($genre);
    $excludedCountry->categories()->attach($genre);
    Rating::create(['film_id' => $first->id, 'user_id' => User::factory()->create()->id, 'ball' => 4]);
    Rating::create(['film_id' => $first->id, 'user_id' => User::factory()->create()->id, 'ball' => 5]);
    Rating::create(['film_id' => $second->id, 'user_id' => User::factory()->create()->id, 'ball' => 2]);
    Review::create(['film_id' => $first->id, 'user_id' => User::factory()->create()->id, 'message' => 'First approved', 'is_approved' => true]);
    Review::create(['film_id' => $first->id, 'user_id' => User::factory()->create()->id, 'message' => 'Second pending', 'is_approved' => false]);

    $query = http_build_query([
        'page' => 1,
        'size' => 1,
        'sortBy' => 'rating',
        'sortDir' => 'desc',
        'category' => $genre->id,
        'country' => $country->id,
        'search' => 'Mirror',
    ]);
    $response = $this->getJson('/api/v1/films?'.$query);

    $response->assertOk()
        ->assertJsonPath('page', 1)
        ->assertJsonPath('size', 1)
        ->assertJsonPath('total', 2)
        ->assertJsonPath('films.0.id', $first->id)
        ->assertJsonPath('films.0.country.name', 'Кыргызстан')
        ->assertJsonPath('films.0.categories.0.id', $genre->id)
        ->assertJsonPath('films.0.ratingAvg', 4.5)
        ->assertJsonPath('films.0.reviewCount', 2);
    expect($response->json('films.0.created_at'))->toMatch('/^\d{4}-\d{2}-\d{2}T.*\.\d{3}Z$/');

    $this->getJson('/api/v1/films?'.http_build_query([
        'sortBy' => 'year',
        'sortDir' => 'asc',
        'country' => $country->id,
        'search' => 'Mirror',
    ]))->assertOk()->assertJsonPath('films.0.id', $first->id);

    $this->getJson('/api/v1/films?'.http_build_query([
        'page' => 2,
        'size' => 1,
        'sortBy' => 'rating',
        'sortDir' => 'desc',
        'category' => $genre->id,
        'country' => $country->id,
        'search' => 'Mirror',
    ]))->assertOk()->assertJsonPath('films.0.id', $second->id);
});

it('returns a film by id and a JSON 404 for an unknown id', function () {
    $country = Country::factory()->create();
    $genre = Category::create(['name' => 'Комедия']);
    $film = apiSpecFilm($country, 'Избранный фильм');
    $film->categories()->attach($genre);

    $this->getJson('/api/v1/films/'.$film->id)
        ->assertOk()
        ->assertJsonPath('id', $film->id)
        ->assertJsonPath('country.id', $country->id)
        ->assertJsonPath('categories.0.name', 'Комедия')
        ->assertJsonPath('ratingAvg', null)
        ->assertJsonPath('reviewCount', 0);

    $this->getJson('/api/v1/films/999999')
        ->assertNotFound()
        ->assertExactJson(['message' => 'Film not found']);
});

it('returns categories with parent and film counts', function () {
    $parent = Category::create(['name' => 'Экшен']);
    $child = Category::create(['name' => 'Приключения', 'parent_id' => $parent->id]);
    $film = apiSpecFilm(Country::factory()->create(), 'Приключение');
    $film->categories()->attach($child);

    $this->getJson('/api/v1/categories')
        ->assertOk()
        ->assertJsonPath('categories.0.id', $parent->id)
        ->assertJsonPath('categories.0.parentCategory', null)
        ->assertJsonPath('categories.0.filmCount', 0)
        ->assertJsonPath('categories.1.id', $child->id)
        ->assertJsonPath('categories.1.parentCategory.id', $parent->id)
        ->assertJsonPath('categories.1.filmCount', 1);
});

it('returns countries with film counts', function () {
    $country = Country::factory()->create(['name' => 'Кыргызстан']);
    apiSpecFilm($country, 'Фильм страны');

    $this->getJson('/api/v1/countries')
        ->assertOk()
        ->assertJsonPath('countries.0.id', $country->id)
        ->assertJsonPath('countries.0.name', 'Кыргызстан')
        ->assertJsonPath('countries.0.filmCount', 1);
});

it('returns all genders', function () {
    $gender = Gender::create(['name' => 'Мужской']);

    $this->getJson('/api/v1/genders')
        ->assertOk()
        ->assertJsonPath('genders.0.id', $gender->id)
        ->assertJsonPath('genders.0.name', 'Мужской');
});

it('returns only approved reviews for an existing film and a JSON 404 otherwise', function () {
    $film = apiSpecFilm(Country::factory()->create(), 'Фильм с отзывами');
    $user = User::factory()->create(['fio' => 'Автор']);
    Review::create(['film_id' => $film->id, 'user_id' => $user->id, 'message' => 'Одобренный текст', 'is_approved' => true]);
    Review::create(['film_id' => $film->id, 'user_id' => $user->id, 'message' => 'Ожидает модерации', 'is_approved' => false]);

    $this->getJson('/api/v1/films/'.$film->id.'/reviews')
        ->assertOk()
        ->assertJsonCount(1, 'reviews')
        ->assertJsonPath('reviews.0.user.fio', 'Автор')
        ->assertJsonPath('reviews.0.message', 'Одобренный текст');
    $this->getJson('/api/v1/films/999999/reviews')
        ->assertNotFound()
        ->assertExactJson(['message' => 'Film not found']);
});

it('signs up a user and returns a bearer token', function () {
    $gender = Gender::create(['name' => 'Женский']);

    $response = $this->postJson('/api/v1/auth/signup', [
        'fio' => 'Тестовый пользователь',
        'email' => 'new-user@example.com',
        'password' => 'secret123',
        'birthday' => '2000-04-15',
        'gender_id' => $gender->id,
    ]);

    $response->assertCreated()
        ->assertJsonPath('status', 'success')
        ->assertJsonPath('fio', 'Тестовый пользователь')
        ->assertJsonStructure(['token', 'id']);
    $this->assertDatabaseHas('users', ['email' => 'new-user@example.com', 'gender_id' => $gender->id]);
    expect(User::query()->where('email', 'new-user@example.com')->value('password'))->not->toBe('secret123');
});

it('signs in valid credentials and rejects invalid credentials', function () {
    $user = User::factory()->create(['email' => 'signin@example.com', 'password' => 'secret123']);

    $this->postJson('/api/v1/auth/signin', ['email' => $user->email, 'password' => 'secret123'])
        ->assertOk()
        ->assertJsonPath('status', 'success')
        ->assertJsonPath('id', $user->id)
        ->assertJsonStructure(['token']);
    $this->postJson('/api/v1/auth/signin', ['email' => $user->email, 'password' => 'wrongpass'])
        ->assertUnauthorized()
        ->assertExactJson(['status' => 'invalid', 'message' => 'Wrong email or password']);
});

it('signs out and revokes the current token', function () {
    $user = User::factory()->create();
    $token = apiSpecToken($user);

    $this->withToken($token)->postJson('/api/v1/auth/signout')
        ->assertOk()
        ->assertExactJson(['status' => 'success']);
    $this->withToken($token)->getJson('/api/v1/users/'.$user->id)->assertUnauthorized();
});

it('returns an authenticated user profile and review/rating counts', function () {
    $user = User::factory()->create(['fio' => 'Владелец профиля']);
    $film = apiSpecFilm(Country::factory()->create(), 'Фильм профиля');
    Review::create(['film_id' => $film->id, 'user_id' => $user->id, 'message' => 'Мой отзыв', 'is_approved' => false]);
    Rating::create(['film_id' => $film->id, 'user_id' => $user->id, 'ball' => 5]);

    $token = apiSpecToken($user);
    $this->withToken($token)->getJson('/api/v1/users/'.$user->id)
        ->assertOk()
        ->assertJsonPath('fio', 'Владелец профиля')
        ->assertJsonPath('gender.id', $user->gender_id)
        ->assertJsonPath('reviewCount', 1)
        ->assertJsonPath('ratingCount', 1);
    $this->withToken($token)->getJson('/api/v1/users/999999')
        ->assertNotFound()->assertExactJson(['message' => 'User not found']);

    $anotherUser = User::factory()->create();
    $this->withToken(apiSpecToken($anotherUser))->getJson('/api/v1/users/'.$user->id)
        ->assertNotFound()->assertExactJson(['message' => 'User not found']);
});

it('updates the authenticated user profile', function () {
    $user = User::factory()->create(['email' => 'before@example.com']);
    $gender = Gender::create(['name' => 'Другое']);

    $this->withToken(apiSpecToken($user))->putJson('/api/v1/users', [
        'fio' => 'Новое имя',
        'email' => 'after@example.com',
        'birthday' => '1999-12-31',
        'gender_id' => $gender->id,
    ])->assertOk()->assertExactJson(['status' => 'success']);

    $this->assertDatabaseHas('users', [
        'id' => $user->id,
        'fio' => 'Новое имя',
        'email' => 'after@example.com',
        'gender_id' => $gender->id,
    ]);
});

it('soft deletes the authenticated user and revokes their tokens', function () {
    $user = User::factory()->create();
    $token = apiSpecToken($user);

    $this->withToken($token)->deleteJson('/api/v1/users')->assertNoContent();
    $this->assertSoftDeleted('users', ['id' => $user->id]);
    $this->assertDatabaseMissing('personal_access_tokens', ['tokenable_id' => $user->id]);
});

it('creates a pending review for the authenticated user', function () {
    $user = User::factory()->create();
    $film = apiSpecFilm(Country::factory()->create(), 'Фильм для отзыва');

    $response = $this->withToken(apiSpecToken($user))->postJson('/api/v1/users/'.$user->id.'/reviews', [
        'film_id' => $film->id,
        'message' => 'Очень хороший фильм',
    ]);

    $response->assertCreated()
        ->assertJsonPath('film.id', $film->id)
        ->assertJsonPath('film.name', 'Фильм для отзыва')
        ->assertJsonPath('message', 'Очень хороший фильм')
        ->assertJsonPath('is_approved', 0);
    $this->assertDatabaseHas('reviews', ['user_id' => $user->id, 'film_id' => $film->id, 'is_approved' => false]);
});

it('lists reviews for the authenticated user', function () {
    $user = User::factory()->create();
    $film = apiSpecFilm(Country::factory()->create(), 'Фильм пользователя');
    Review::create(['film_id' => $film->id, 'user_id' => $user->id, 'message' => 'Текст отзыва', 'is_approved' => true]);

    $token = apiSpecToken($user);
    $this->withToken($token)->getJson('/api/v1/users/'.$user->id.'/reviews')
        ->assertOk()
        ->assertJsonCount(1, 'reviews')
        ->assertJsonPath('reviews.0.film.name', 'Фильм пользователя')
        ->assertJsonPath('reviews.0.is_approved', 1);
    $this->withToken($token)->getJson('/api/v1/users/999999/reviews')
        ->assertNotFound()->assertExactJson(['message' => 'User not found']);
});

it('deletes the authenticated user review and returns specified not-found messages', function () {
    $user = User::factory()->create();
    $film = apiSpecFilm(Country::factory()->create(), 'Фильм пользователя');
    $review = Review::create(['film_id' => $film->id, 'user_id' => $user->id, 'message' => 'Текст отзыва', 'is_approved' => false]);
    $token = apiSpecToken($user);

    $this->withToken($token)->deleteJson('/api/v1/users/'.$user->id.'/reviews/'.$review->id)->assertNoContent();
    $this->assertSoftDeleted('reviews', ['id' => $review->id]);
    $this->withToken($token)->deleteJson('/api/v1/users/999999/reviews/'.$review->id)
        ->assertNotFound()->assertExactJson(['message' => 'User not found']);
    $this->withToken($token)->deleteJson('/api/v1/users/'.$user->id.'/reviews/999999')
        ->assertNotFound()->assertExactJson(['message' => 'Review not found']);
});

it('creates one rating per film and reports an existing score', function () {
    $user = User::factory()->create();
    $film = apiSpecFilm(Country::factory()->create(), 'Фильм с оценкой');
    $token = apiSpecToken($user);

    $this->withToken($token)->postJson('/api/v1/users/'.$user->id.'/ratings', ['film_id' => $film->id, 'ball' => 5])
        ->assertCreated()
        ->assertJsonPath('film.name', 'Фильм с оценкой')
        ->assertJsonPath('score', 5);
    $this->withToken($token)->postJson('/api/v1/users/'.$user->id.'/ratings', ['film_id' => $film->id, 'ball' => 4])
        ->assertUnauthorized()
        ->assertExactJson(['status' => 'invalid', 'message' => 'Score exist']);
    $this->assertDatabaseCount('ratings', 1);
});

it('lists ratings for the authenticated user', function () {
    $user = User::factory()->create();
    $film = apiSpecFilm(Country::factory()->create(), 'Фильм пользователя');
    Rating::create(['film_id' => $film->id, 'user_id' => $user->id, 'ball' => 3]);

    $token = apiSpecToken($user);
    $this->withToken($token)->getJson('/api/v1/users/'.$user->id.'/ratings')
        ->assertOk()
        ->assertJsonCount(1, 'ratings')
        ->assertJsonPath('ratings.0.film.name', 'Фильм пользователя')
        ->assertJsonPath('ratings.0.score', 3);
    $this->withToken($token)->getJson('/api/v1/users/999999/ratings')
        ->assertNotFound()->assertExactJson(['message' => 'User not found']);
});

it('deletes the authenticated user rating and returns specified not-found messages', function () {
    $user = User::factory()->create();
    $film = apiSpecFilm(Country::factory()->create(), 'Фильм пользователя');
    $rating = Rating::create(['film_id' => $film->id, 'user_id' => $user->id, 'ball' => 4]);
    $token = apiSpecToken($user);

    $this->withToken($token)->deleteJson('/api/v1/users/'.$user->id.'/ratings/'.$rating->id)->assertNoContent();
    $this->assertDatabaseMissing('ratings', ['id' => $rating->id]);
    $this->withToken($token)->deleteJson('/api/v1/users/999999/ratings/'.$rating->id)
        ->assertNotFound()->assertExactJson(['message' => 'User not found']);
    $this->withToken($token)->deleteJson('/api/v1/users/'.$user->id.'/ratings/999999')
        ->assertNotFound()->assertExactJson(['message' => 'Rating not found']);
});

it('requires a bearer token for every private endpoint', function () {
    $requests = [
        ['POST', '/api/v1/auth/signout'],
        ['GET', '/api/v1/users/1'],
        ['PUT', '/api/v1/users'],
        ['DELETE', '/api/v1/users'],
        ['POST', '/api/v1/users/1/reviews'],
        ['GET', '/api/v1/users/1/reviews'],
        ['DELETE', '/api/v1/users/1/reviews/1'],
        ['POST', '/api/v1/users/1/ratings'],
        ['GET', '/api/v1/users/1/ratings'],
        ['DELETE', '/api/v1/users/1/ratings/1'],
    ];

    foreach ($requests as [$method, $uri]) {
        $this->json($method, $uri)->assertUnauthorized();
    }
});
