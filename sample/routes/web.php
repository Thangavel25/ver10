<?php


use App\Http\Controllers\Testcontroller;
use App\Http\Controllers\HelpController;


Route::get('/contact',[Testcontroller::class,'index']);


// Route::get('/test',[HelpController::class,'test'])->Middleware('admin');

Route::get('/user',[HelpController::class,'user'])->Middleware('user');
Route::get('/test', [HelpController::class, 'test'])->middleware('admin');