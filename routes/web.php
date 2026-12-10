<?php


use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FolderController;
use App\Http\Controllers\FileController;

use App\Models\Folder;

Route::get('/', function () {
    return Auth::check()
    ? redirect()->route('dashboard')
    : redirect()->route('login');
});



// Yalnız qonaqlar (login olmayanlar)
Route::middleware('guest')->group(function(){
    Route::get('/register',[AuthController::class, 'showRegister'])->name('register');
    Route::post('/register',[AuthController::class, 'register']);

    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login',[AuthController::class, 'login'])->middleware('throttle:5,1');
});


//Yalniz login olmuslar

Route::middleware('auth')->group(function(){
    Route::post('/logout',[AuthController::class, 'logout' ])->name('logout');


    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::resource('folders',FolderController::class)
    ->only(['index','show','store','update','destroy']);

    Route::get('/files/{file}/download',[FileController::class,'download'])->name('files.download');

    Route::resource('files', FileController::class)
    ->only(['show','store','update','destroy']);
});