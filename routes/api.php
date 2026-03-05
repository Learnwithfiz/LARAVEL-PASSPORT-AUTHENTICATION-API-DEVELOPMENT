<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

Route::post('/register',[UserController::class,'OnRegister']);
Route::post('/login',[UserController::class,'OnLogin']);

Route::middleware('auth:api')->group(function(){
    Route::get('/admin-dashboard',[UserController::class,'OnAdminDashboard']);
    Route::post('logout',[UserController::class,'OnLogout']);
});

