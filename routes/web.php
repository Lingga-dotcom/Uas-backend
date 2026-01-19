<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    // Mengembalikan pesan JSON, bukan view HTML
    return response()->json([
        'status' => true,
        'message' => 'Backend API Biology is Running...'
    ]);
});