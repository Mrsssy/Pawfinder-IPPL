<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\FacilityController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ArticleController;

// Halaman Utama / Landing Page
Route::get('/', function () {
    return view('landing');
})->name('home');

// Halaman Artikel (Bisa diakses sebelum & sesudah login)
Route::get('/artikel', [ArticleController::class, 'index'])->name('articles.index');
Route::get('/artikel/{slug}', [ArticleController::class, 'show'])->name('articles.show');

// Auth Routes (Guest Only)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    // Lupa Password & Reset Password (Arahkan link ke Gmail pengguna)
    Route::get('/forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
    Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
    Route::get('/reset-password/{token}', [ForgotPasswordController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [ForgotPasswordController::class, 'reset'])->name('password.update');
});

// Logout (Authenticated Only)
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Protected Routes (Harus Login)
Route::middleware('auth')->group(function () {

    // Halaman Peta Fasilitas
    Route::get('/map', [FacilityController::class, 'index'])->name('map');

    // Endpoint API khusus untuk JavaScript peta memuat data fasilitas
    Route::get('/api/facilities', [FacilityController::class, 'getData']);

    // Halaman Tampilan Chat AI Paw Assistant
    Route::get('/chat', function () {
        return view('chat');
    })->name('chat');

    // Endpoint API untuk Mengirim Pesan ke ChatController
    Route::post('/chat/send', [ChatController::class, 'sendMessage'])->name('chat.send');

    // Halaman Profil User
    Route::get('/profil', [ProfileController::class, 'show'])->name('profile.show');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');
});