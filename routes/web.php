<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CvController;

Route::get('/', [CvController::class, 'index'])->name('cv.index');
Route::get('/cv', [CvController::class, 'index'])->name('cv.alias');
