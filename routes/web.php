<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CardController;
use App\Http\Controllers\UserController;


Route::get('/', function () {
    return view('welcome');
})->name('welcome');


Route::get('/singin', function () {
    return view('singin');
})->name('singin');


Route::get('/login', function () {
    return view('login');
})->name('login');


Route::get('/registr', function () {
    return view('registr');
})->name('registr');

Route::post('/send_user', [UserController::class, 'store']);
Route::get('/del_user/{id}', [UserController::class, 'del_user']);
Route::post('/login', [UserController::class, 'login']);

Route::post('/card_temp', [CardController::class, 'temp'])->name('card_temp');
Route::get('/template/{id}', [CardController::class, 'show_temp'])->name('card_temp');


// Route::get('/cartmp', function () {
//     return view('cartmp');
// })->name('cartmp');


Route::get('/userdash', function () {
    return view('userdash');
})->name('userdash');

Route::get('/Digital_id', function () {
    return view('Digital_id');
})->name('Digital_id');


Route::get('/caredit', function () {
    return view('caredit');
})->name('caredit');


Route::get('/cardGallery', function () {
    return view('cardGallery');
})->name('cardGallery');


