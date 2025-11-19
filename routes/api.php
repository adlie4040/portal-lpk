<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum'])->group(function () {

    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    // contoh API hanya untuk admin
    Route::middleware(['role:admin'])->group(function () {
        Route::get('/admin/data', function () {
            return ['message' => 'API admin'];
        });
    });

    // contoh API untuk siswa
    Route::middleware(['role:siswa'])->group(function () {
        Route::get('/siswa/data', function () {
            return ['message' => 'API siswa'];
        });
    });

});
