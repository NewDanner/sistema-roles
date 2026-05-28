<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;

// Ruta raíz → login
Route::get('/', function () {
    return redirect()->route('login');
});

// ──────────────────────────────────────────
// Rutas públicas (sin sesión)
// ──────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login',    [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login',   [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register',[AuthController::class, 'register'])->name('register.post');
});

// ──────────────────────────────────────────
// Logout (requiere sesión activa)
// ──────────────────────────────────────────
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// ──────────────────────────────────────────
// Rutas de Administrador
// ──────────────────────────────────────────
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/users',           [AdminController::class, 'index'])->name('users');
    Route::get('/users/create',    [AdminController::class, 'create'])->name('create');
    Route::post('/users',          [AdminController::class, 'store'])->name('store');
    Route::get('/users/{user}/edit',   [AdminController::class, 'edit'])->name('edit');
    Route::put('/users/{user}',        [AdminController::class, 'update'])->name('update');
    Route::delete('/users/{user}',     [AdminController::class, 'destroy'])->name('destroy');
});

// ──────────────────────────────────────────
// Rutas de Usuario
// ──────────────────────────────────────────
Route::middleware(['auth', 'role:user'])->prefix('user')->name('user.')->group(function () {
    Route::get('/profile', [UserController::class, 'profile'])->name('profile');
});
