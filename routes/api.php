<?php

use App\Http\Controllers\Api\CafeApiController;
use Illuminate\Support\Facades\Route;


// FR-003: Rekomendasi kafe (dipindah ke web.php agar bisa baca session login)
// Route::get('/cafes/recommendations', [CafeApiController::class, 'recommendations']);

Route::get('/cafes/search', [CafeApiController::class, 'search']);
Route::get('/cafes/{id}', [CafeApiController::class, 'show'])->where('id', '[0-9]+');

