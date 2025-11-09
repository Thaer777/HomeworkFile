<?php

use App\Http\Controllers\FirstController;
use App\Http\Controllers\ProductController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
Route::post('/user/login',[FirstController::class,'checkUserName']);
Route::get('/user/names',[FirstController::class,'getAllName']);
Route::post('/user/import_json',[FirstController::class,'checkProfileExsit']);
Route::post('product/creat',[ProductController::class,'creatProduct']);
Route::get('product/read',[ProductController::class,'index']);
Route::put('product/update/{id}',[ProductController::class,'updateProduct']);
Route::delete('product/delete/{id}',[ProductController::class,'deleteProduct']);
