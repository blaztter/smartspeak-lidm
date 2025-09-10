<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ClassroomController;
use App\Http\Controllers\PracticeController;

// Welcome page
Route::get('/', [AuthController::class, 'showLogin'])->name('welcome');
// Optional GET endpoints to show the correct tab without 405 errors
Route::get('/login', function () {
    return view('welcome', ['openRegister' => false]);
})->name('login.show');
Route::get('/register', function () {
    return view('welcome', ['openRegister' => true]);
})->name('register.show');

// Authentication routes
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::post('/register', [AuthController::class, 'register'])->name('register');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Dashboard routes (protected by auth middleware)
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'dashboard'])->name('dashboard');
    Route::get('/challenges', [DashboardController::class, 'challenges'])->name('challenges');
    Route::get('/classes', [DashboardController::class, 'classes'])->name('classes');
    Route::get('/classes/{classroom}', [ClassroomController::class, 'show'])->name('classes.show');
    Route::get('/profile', [DashboardController::class, 'profile'])->name('profile');
    // Practice
    Route::get('/practice/gesture-mimik', [PracticeController::class, 'showGesture'])->name('practice.gesture');
    Route::post('/practice', [PracticeController::class, 'store'])->name('practice.store');

    // Classroom actions
    Route::post('/classes', [ClassroomController::class, 'store'])->name('classes.store');
    Route::post('/classes/join', [ClassroomController::class, 'join'])->name('classes.join');
    Route::post('/classes/{classroom}/assignments', [ClassroomController::class, 'storeAssignment'])->name('classes.assignments.store');
    Route::post('/assignments/{assignment}/submit', [ClassroomController::class, 'submitAssignment'])->name('assignments.submit');
    Route::post('/submissions/{submission}/grade', [ClassroomController::class, 'gradeSubmission'])->name('submissions.grade');
});
