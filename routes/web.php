<?php

use App\Http\Controllers\Front\HomePageController;
use Illuminate\Support\Facades\Route;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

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