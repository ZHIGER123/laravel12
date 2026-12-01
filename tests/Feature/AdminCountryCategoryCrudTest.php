<?php

use App\Models\Admin;
use App\Models\Category;
use App\Models\Country;

beforeEach(function () {
    $this->actingAs(Admin::factory()->create(), 'admin');
});

it('creates, updates and deletes countries', function () {
    $this->post(route('admin.countries.store'), ['name' => 'Канада'])
        ->assertRedirect(route('admin.countries.index'));

    $country = Country::query()->where('name', 'Канада')->firstOrFail();
    $this->put(route('admin.countries.update', $country), ['name' => 'Канада (обновлено)'])
        ->assertRedirect(route('admin.countries.index'));

    $this->assertDatabaseHas('countries', ['id' => $country->id, 'name' => 'Канада (обновлено)']);
    $this->delete(route('admin.countries.destroy', $country))->assertRedirect(route('admin.countries.index'));
    $this->assertDatabaseMissing('countries', ['id' => $country->id]);
});

it('creates, updates and soft deletes hierarchical genres', function () {
    $parent = Category::create(['name' => 'Драма']);
    $this->post(route('admin.categories.store'), ['name' => 'Историческая драма', 'parent_id' => $parent->id])
        ->assertRedirect(route('admin.categories.index'));

    $child = Category::query()->where('name', 'Историческая драма')->firstOrFail();
    $this->put(route('admin.categories.update', $child), ['name' => 'Исторический фильм', 'parent_id' => $parent->id])
        ->assertRedirect(route('admin.categories.index'));

    $this->assertDatabaseHas('categories', ['id' => $child->id, 'name' => 'Исторический фильм']);
    $this->delete(route('admin.categories.destroy', $child))->assertRedirect(route('admin.categories.index'));
    $this->assertSoftDeleted('categories', ['id' => $child->id]);
});
