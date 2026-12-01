<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CategoryFilmController;
use App\Http\Controllers\Admin\CountryController;
use App\Http\Controllers\Admin\FilmController;
use App\Http\Controllers\Admin\RatingFilmController;
use App\Http\Controllers\Admin\ReviewFilmController;
use App\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/login', [AuthController::class, 'index'])->name('admin.login');
Route::post('/login', [AuthController::class, 'login'])->name('admin.login.submit');

Route::middleware('auth:admin')->name('admin.')->group(function () {
    Route::view('/', 'admin.dashboard')->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::resource('countries', CountryController::class)->except(['show']);
    Route::resource('categories', CategoryController::class)->except(['show']);
    Route::resource('films', FilmController::class)->except(['show']);
    Route::resource('films.categories', CategoryFilmController::class)
        ->only(['index', 'create', 'store', 'destroy'])
        ->parameters(['categories' => 'category']);

    Route::resource('users', UserController::class)->only(['index', 'destroy']);
    Route::patch('users/{user}/restore', [UserController::class, 'restore'])->name('users.restore');

    Route::get('reviews', [ReviewFilmController::class, 'index'])->name('reviews.index');
    Route::get('films/{film}/reviews', [ReviewFilmController::class, 'film'])->name('films.reviews.index');
    Route::patch('reviews/{review}/approved', [ReviewFilmController::class, 'approved'])->name('reviews.approved');
    Route::delete('reviews/{review}', [ReviewFilmController::class, 'destroy'])->name('reviews.destroy');

    Route::get('ratings', [RatingFilmController::class, 'index'])->name('ratings.index');
    Route::get('films/{film}/ratings', [RatingFilmController::class, 'film'])->name('films.ratings.index');
    Route::delete('ratings/{rating}', [RatingFilmController::class, 'destroy'])->name('ratings.destroy');
});
