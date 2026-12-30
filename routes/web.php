<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MediaPageController;

Route::get('/media', [MediaPageController::class, 'index']);
Route::get('/', function () {
    return view('welcome');
});
