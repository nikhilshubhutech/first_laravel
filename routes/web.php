<?php

use App\Http\Controllers\UserController;
use App\Http\Middleware\AgeCheck;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('home');
// });

// Route::get('/userform', function () {
//     return view('userform');
// });

// Route::post('adduser', [UserController::class, 'addUser']);

Route::view('/', 'home');
Route::view('/test', 'test');
Route::view('/about', 'about');
Route::get('/user',[UserController::class,'index']);



// Route::view('about','about')->middleware('middlewareGroup1');
// Route::view('/test', 'test')->middleware(AgeCheck::class);


// Middleware group
// Route::middleware('Check1')->group(function(){
//     Route::view('/','home');
//     Route::view('/test','test');
//     Route::view('/about','about');
// });
