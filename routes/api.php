<?php

use App\Http\Controllers\FirstController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
Route::post('/user/login',[FirstController::class,'checkUserName']);
Route::get('/user/names',[FirstController::class,'getAllName']);

Route::post('/user/import_json',[FirstController::class,'checkProfileExsit']);
