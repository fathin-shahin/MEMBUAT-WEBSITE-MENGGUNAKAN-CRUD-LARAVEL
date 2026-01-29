<?php
use App\Http\Livewire\Posts;
use Illuminate\Support\Facades\Route;

// Halaman Beranda (Landing Page)
Route::get('/', function () {
    return view('beranda');
})->name('beranda');

// Halaman Login
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

// Halaman Register Custom
Route::get('/register', function () {
    return view('auth.register');
})->name('register');

Route::middleware(['auth:sanctum', 'verified'])->get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');

// Posts Livewire route
Route::get('/posts', Posts::class)->name('posts');

// Team Settings route (protected)
Route::middleware(['auth:sanctum', 'verified'])->group(function () {
    Route::get('/team-settings', function () {
        return view('team-settings');
    })->name('team.settings');
});