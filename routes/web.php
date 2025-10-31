<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\GoogleController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/
// Login page
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

// Google OAuth
Route::get('login/google', [GoogleController::class, 'redirectToGoogle'])->name('login.google');
Route::get('login/google/callback', [GoogleController::class, 'handleGoogleCallback'])->name('login.google.callback');

Route::get('/dashboard', function () {
    $user = session('user');
    if (!$user) {
        return redirect('/login');
    }
    return view('dashboard', ['user' => $user]);
});

// Logout
Route::post('logout', [GoogleController::class, 'logout'])->name('logout');
