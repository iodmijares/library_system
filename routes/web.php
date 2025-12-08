<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;

Route::get('/', function () {
    return view('welcome');
});
// Guest auth routes
Route::middleware('guest')->group(function () {
    Route::get('register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('register', [RegisterController::class, 'register']);

    Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('login', [LoginController::class, 'login']);
});

Route::post('logout', [LoginController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('categories', CategoryController::class)->except(['show']);
    Route::resource('books', BookController::class)->except(['show']);
    Route::resource('students', StudentController::class);
    Route::resource('users', \App\Http\Controllers\UserController::class)->except(['show']);

    Route::get('transactions/borrow', [TransactionController::class, 'borrowForm'])->name('transactions.borrowForm');
    Route::post('transactions/borrow', [TransactionController::class, 'borrow'])->name('transactions.borrow');
    Route::get('transactions/return', [TransactionController::class, 'returnForm'])->name('transactions.returnForm');
    Route::post('transactions/return', [TransactionController::class, 'markReturned'])->name('transactions.markReturned');

    // profile
    Route::get('profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('profile', [ProfileController::class, 'update'])->name('profile.update');
});
