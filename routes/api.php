<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\SubfilumController;
use App\Http\Controllers\Api\AnimalClassController; 
use App\Http\Controllers\Api\SpeciesController;     

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::apiResource('subfilums', SubfilumController::class);         // class induk
Route::apiResource('animal-classes', AnimalClassController::class); // class anak
Route::apiResource('species', SpeciesController::class);            // class cucu