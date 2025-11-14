<?php

use App\Http\Controllers\ADMIN\DashboardController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BelajarController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LoginController;

//route get: ingin melihat, membaca
Route::get('/', function () {
    return view('welcome');
});

Route::get('/', [HomeController::class, 'index']);
Route::get('login', [LoginController::class, 'index'])->name('login');
Route::post('action-login', [LoginController::class, 'actionLogin'])->name('action-login');
Route::get('sign-out', [\App\Http\Controllers\LoginController::class, 'logout'])->name('sign-out');

//resource route dari laravel tanpa nulis get, post, dll
//awalan di depan buat pake routenya
Route::prefix('admin')->group(function(){
    Route::resource('dashboard', \App\Http\Controllers\ADMIN\DashboardController::class);
    Route::resource('user', \App\Http\Controllers\ADMIN\UserController::class);
    Route::resource('blog', \App\Http\Controllers\ADMIN\BlogController::class);
});
//get, post, put, delete

Route::get('belajar', [BelajarController::class, 'index']);
Route::get('aritmatika', [BelajarController::class, 'create']);
Route::get('aritmatika/tambah', [BelajarController::class, 'tambah']);
Route::get('aritmatika/kurang', [BelajarController::class, 'kurang']);
Route::get('aritmatika/bagi', [BelajarController::class, 'bagi']) ->name('aritmatika.bagi');
Route::get('aritmatika/kali', [BelajarController::class, 'kali']) ->name('aritmatika.kali');

Route::post('tambah-action', [BelajarController::class, 'tambahAction']) -> name('tambah-action');
Route::post('kurang-action', [BelajarController::class, 'kurangAction']) -> name('kurang-action');
Route::post('bagi-action', [BelajarController::class, 'bagiAction']) -> name('bagi-action');
Route::post('kali-action', [BelajarController::class, 'kaliAction']) -> name('kali-action');
