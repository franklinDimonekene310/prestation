<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PrestationController;

Route::get('/prestation', function () {
    return view('welcome');
});


Route::get('/', [PrestationController::class,'prestation'])->name('prestation');