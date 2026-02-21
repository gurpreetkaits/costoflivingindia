<?php

use App\Http\Controllers\CityController;
use App\Http\Controllers\CompareController;
use App\Http\Controllers\ContributionController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/api/search', [HomeController::class, 'search'])->name('search');

Route::get('/cities', [CityController::class, 'index'])->name('cities.index');
Route::get('/cities/{city}', [CityController::class, 'show'])->name('cities.show');

Route::get('/compare', [CompareController::class, 'index'])->name('compare');

Route::get('/contribute', [ContributionController::class, 'create'])->name('contribute');
Route::post('/contribute', [ContributionController::class, 'store'])->middleware('throttle:5,60');
Route::post('/contributions/{contribution}/flag', [ContributionController::class, 'flag'])->middleware('throttle:3,60')->name('contributions.flag');
