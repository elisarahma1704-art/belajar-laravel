<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\MahasiswaApiController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Endpoint CRUD untuk Data Mahasiswa (/api/mahasiswa)
Route::apiResource('mahasiswa', MahasiswaApiController::class);