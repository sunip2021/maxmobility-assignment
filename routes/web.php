<?php

use App\Http\Controllers\FrontendController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/',[FrontendController::class,'index'])->name('frontend.index');
Route::get('/show-post/{id}', [FrontendController::class, 'show'])->name('frontend.show');

Route::get('/login',[UserController::class,'login'])->name('login');
Route::post('/loginaction',[UserController::class,'loginAction'])->name('loginaction');
Route::get('/register',[UserController::class,'register'])->name('register');
Route::post('/save-user',[UserController::class,'saveUser'])->name('saveuser');
Route::group(['middleware' => 'chkuser'], function () {
    Route::resource('post',PostController::class);
});
Route::get('/logout', function () {
    Auth::logout();
    return redirect()->route('login');
})->name('logout');