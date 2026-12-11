
<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

// Redirect homepage to the Student list
Route::get('/', function () {
    return redirect()->route('students.index');
});

// Login and register routes, only for logged out users
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Protected routes, only for logged in users
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Load student data (must be before the resource route)
    Route::get('/students/data', [StudentController::class, 'data'])->name('students.data');

    // Register all seven Student CRUD routes
    Route::resource('students', StudentController::class);

    // Search courses (must be before the resource route)
    Route::get('/courses/search', [CourseController::class, 'search'])->name('courses.search');

    // Register all seven Course CRUD routes
    Route::resource('courses', CourseController::class);
});
