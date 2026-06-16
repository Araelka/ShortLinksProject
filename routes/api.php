<?php

use App\Http\Controllers\Api\ApiController;
use Illuminate\Support\Facades\Route;

Route::post('/links', [ApiController::class, 'store']);
Route::get('/links/{code}/stats', [ApiController::class, 'stats']);