<?php

use App\Http\Controllers\RegisteredUserController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function (){
    Route::post('register', [RegisteredUserController::class, 'store']);
});
