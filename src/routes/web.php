<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\calculcontrol;

Route::get('/calculator', [calculcontrol::class, 'index'])
    ->name('calculator');

Route::post('/calculator', [calculcontrol::class, 'calculate'])
    ->name('calculator.calculate');