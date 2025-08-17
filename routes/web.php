<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Front\HomePageController;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';

Route::get('/a', function () {
    return view('welcome');
});

Route::group(['prefix' => LaravelLocalization::setLocale(), 'middleware' => ['localeSessionRedirect', 'localizationRedirect', 'localeViewPath']], function () {

    Route::get('/b', function () {
        return view('home');
    });

    Route::get('/c', [HomePageController::class, 'about']);

    Route::get('/d', [HomePageController::class, 'getEmp']);

    Route::get('/get_task', [HomePageController::class, 'getTask']);
    Route::post('/save_task', [HomePageController::class, 'saveTask'])->name('save');

});

Route::get('page1', [HomePageController::class, 'index'])->middleware('check');
Route::get('page2', [HomePageController::class, 'index2'])->name('page2');