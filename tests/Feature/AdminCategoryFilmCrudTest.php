<?php

use App\Models\Admin;
use App\Models\Category;
use App\Models\Country;
use App\Models\Film;

beforeEach(function () {
    $this->actingAs(Admin::factory()->create(), 'admin');
});

it('lists, adds and removes genres for a film', function () {
    $country = Country::factory()->create();
    $film = Film::create([
        'name' => 'Кино',
        'country_id' => $country->id,
        'duration' => 95,
        'year_of_issue' => 2020,
        'age' => 6,
        'link_video' => 'https://example.com/watch',
    ]);
    $category = Category::factory()->create(['name' => 'Детектив']);

    $this->get(route('admin.films.categories.index', $film))
        ->assertOk()
        ->assertSee('У фильма пока нет жанров.');

    $this->post(route('admin.films.categories.store', $film), ['category_id' => $category->id])
        ->assertRedirect(route('admin.films.categories.index', $film));
    $this->assertDatabaseHas('category_films', [
        'film_id' => $film->id,
        'category_id' => $category->id,
    ]);

    $this->get(route('admin.films.categories.index', $film))
        ->assertOk()
        ->assertSee('Детектив');

    $this->delete(route('admin.films.categories.destroy', [$film, $category]))
        ->assertRedirect(route('admin.films.categories.index', $film));
    $this->assertDatabaseMissing('category_films', [
        'film_id' => $film->id,
        'category_id' => $category->id,
    ]);
});

it('does not allow assigning a genre to the same film twice', function () {
    $country = Country::factory()->create();
    $film = Film::create([
        'name' => 'Кино',
        'country_id' => $country->id,
        'duration' => 95,
        'year_of_issue' => 2020,
        'age' => 6,
        'link_video' => 'https://example.com/watch',
    ]);
    $category = Category::factory()->create();
    $film->categories()->attach($category);

    $this->from(route('admin.films.categories.create', $film))
        ->post(route('admin.films.categories.store', $film), ['category_id' => $category->id])
        ->assertSessionHasErrors('category_id');
    $this->assertDatabaseCount('category_films', 1);
});
