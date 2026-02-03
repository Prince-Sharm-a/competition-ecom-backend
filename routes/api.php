<?php

use App\Http\Controllers\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/login',[AuthController::class,'userlogin'])->name('user.login');
Route::post('/register',[AuthController::class,'userRegister'])->name('user.register');

Route::middleware('')->prefix('user')->group(function (){
    
});

Route::middleware('')->prefix('vendor')->group(function (){
    
});

Route::middleware('')->prefix('admin')->group(function (){
    
});