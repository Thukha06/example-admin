<?php

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserFormController;



// Public landing page or redirect
Route::get('/', function () {
    return redirect()->route(Auth::check() ? 'dashboard' : 'login');
});

// Authenticated user routes
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', fn() => view('admin.pages.dashboard'))->name('dashboard');
    Route::get('/general-forms', fn() => view('admin.pages.general-forms'));
    Route::get('/advanced-forms', fn() => view('admin.pages.advanced-forms'));
    Route::get('/simple-tables', fn() => view('admin.pages.simple-tables'));
    Route::get('/data-tables', fn() => view('admin.pages.data-tables'));
});



// Admin-only routes
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/add-user', [UserFormController::class, 'create'])->name('register.form');
    Route::post('/add-user', [UserFormController::class, 'store'])->name('register.store');

    Route::get('/users/{user}/edit', [UserFormController::class, 'edit'])->name('users.edit');
    Route::put('/users/{user}', [UserFormController::class, 'update'])->name('users.update');

    Route::get('/view-users', [UserFormController::class, 'index']);

    Route::delete('/users/{user}', [UserFormController::class, 'destroy'])->name('users.destroy');
});



// Login/Register routes
Route::get('/login', function () {
    return view('admin.pages.auth.login');
})->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

Route::get('/register', function () {
    return view('admin.pages.auth.register');
})->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');



// Show forgot form
Route::get('/forgot-password', function () {
    return view('admin.pages.auth.forgot-password');
})->name('password.request');

// Handle send email
Route::post('/forgot-password', [AuthController::class, 'forgot_password'])->name('password.email');

// Show reset form
Route::get('/reset-password/{token}', function ($token, Request $request) {
    return view('admin.pages.auth.reset-password', [
        'token' => $token,
        'email' => $request->query('email'), // fetch from URL
    ]);
})->name('password.reset');

// Handle reset
Route::post('/reset-password', [AuthController::class, 'reset_password'])->name('password.update');
