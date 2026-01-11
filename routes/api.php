<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\PersonController;

Route::post('submit', [PersonController::class, 'store']);
