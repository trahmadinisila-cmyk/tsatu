<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaController;

/*
|--------------------------------------------------------------------------
| Basic Routing
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('home');
});

Route::get('/gallery', fn () => view ('pages.Gallery'));
Route::get('/contact', fn () => 'Contact');
Route::get('/about', fn () => 'About');
Route::get('/user/{user}', fn ($user) => "My name is {$user}");
Route::get('/user/{user}', fn ($user) => "My name is {$user}")->whereAlphaNumeric('user');

Route::get('/user/{id}/{name}', function ($id, $name) {
return "My id is {$id} and my name is {$name}";
})->whereNumber('id')->whereAlpha('name');

Route::get('/user', function () {
    return "My name is " . request('name');
});

/*
|--------------------------------------------------------------------------
| Routing ke Controller
|--------------------------------------------------------------------------
*/

Route::get('/mahasiswa', [MahasiswaController::class, 'index']);

Route::get('/mahasiswa/{nama}', [MahasiswaController::class, 'show'])
     ->whereAlpha('nama');
