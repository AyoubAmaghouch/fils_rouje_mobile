<?php

use App\Http\Controllers\HelloWorldController;
use Illuminate\Support\Facades\Route;

Route::get('/hello', HelloWorldController::class);

Route::get('/', function () {
    return view('welcome');
});
