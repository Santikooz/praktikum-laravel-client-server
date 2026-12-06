<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\UserController;

// Route resource standar
Route::apiResource('/v1/users', UserController::class);

// Tambahan agar method POST bisa dipakai untuk update data berdasarkan ID
Route::post('/v1/users/{id}', [UserController::class, 'update']);
