<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\Auth\AuthenicatedSessionController;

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




Route::get('/', function () {
    return Inertia::render('Home/Home');
});

//for this
Route::get('/dashboardtest', function () {
    return Inertia::render('Dashboard/Index');
});



//for dummy
Route::get('/home', function () {
    return Inertia::render('Home/Home');
});
