<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::middleware('')->prefix('user')->group(function (){
    
});

Route::middleware('')->prefix('vendor')->group(function (){
    
});

Route::middleware('')->prefix('admin')->group(function (){
    
});