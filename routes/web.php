<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SiswaController;

Route::get('/', [SiswaController::class, 'index'])->name('home');
Route::get('/students', [SiswaController::class, 'index'])->name('siswas.index');
Route::get('/students/create', [SiswaController::class, 'create'])->name('siswas.create');
Route::post('/students', [SiswaController::class, 'store'])->name('siswas.store');
Route::get('/students/{siswa}', [SiswaController::class, 'show'])->name('siswas.show');
Route::get('/students/{siswa}/edit', [SiswaController::class, 'edit'])->name('siswas.edit');
Route::put('/students/{siswa}', [SiswaController::class, 'update'])->name('siswas.update');
Route::delete('/students/{siswa}', [SiswaController::class, 'destroy'])->name('siswas.destroy');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'registerForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
