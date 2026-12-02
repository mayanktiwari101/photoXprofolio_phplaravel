<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\Auth\AuthenicatedSessionController;
use App\Http\Controllers\UserController;

Route::get('/', function () {

    return Inertia::render('Home', [
        'message' => 'Vue, Inertia and Bootstrap are working!'
    ]);

});


//for Auth
Route::get('login', [AuthenicatedSessionController::class, 'create'])
    ->name('login')
    ->middleware('guest');

Route::post('login', [AuthenicatedSessionController::class, 'store'])
    ->name('login.store')
    ->middleware('guest');


// Users
Route::get('users', [UserController::class, 'index'])
->name('users')
->middleware('auth');


//Dashboard
Route::get('/dashboardtest', function () {
    return Inertia::render('Dashboard/Index');
})->name('dashboard')->middleware('auth');




Route::get('/', function () {
    return Inertia::render('Home/Home');
})->name('home')->middleware('auth');
