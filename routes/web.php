<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MovieController;
use App\Http\Controllers\PeopleController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [MovieController::class, 'index'])
    ->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/popular', [MovieController::class, 'showGenreMovies'])->name('popular');

Route::get('/movies/search', [MovieController::class, 'searchMovies'])->name('movies.search');
Route::get('/movies/{movieid}', [MovieController::class, 'showMovieDetails'])->name('movies.detail');


Route::get('/people', [PeopleController::class, 'index'])->name('people');
Route::get('/people/{personId}', [PeopleController::class, 'showPersonDetails'])->name('people.details');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Route::get('/movie', [MovieController::class, 'show'])->name('movie.show');

require __DIR__.'/auth.php';