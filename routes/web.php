<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdmissionController;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/slip', [AdmissionController::class, 'view']);
Route::get('/slip/download', [AdmissionController::class, 'download']);