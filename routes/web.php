<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\MainPageController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\ApplicationController;


Route::get('/', MainPageController::class);

Route::get('/feedback', [FeedbackController::class, 'showFeedbackForm']);
Route::post('/feedback-create', [FeedbackController::class, 'createFeedback']);

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');

    Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
});

Route::middleware('auth')->group(function () {
    Route::get('/logout', [AuthController::class, 'logout']);

    Route::get('/profile', [ApplicationController::class, 'showProfilePage']);
    Route::post('/create-comment', [ApplicationController::class, 'createComment']);

    Route::get('/create-application/{room_id?}', [ApplicationController::class, 'showApplicationCreateForm']);
    Route::post('/create-application', [ApplicationController::class, 'createApplication']);
});

Route::middleware('admin')->group(function () {
    Route::get('/admin/applications', [AdminController::class, 'showAdminApplicationsPage']);
    Route::get('/admin/users', [AdminController::class, 'showAdminUsersPage']);

    Route::post('/switch-status', [AdminController::class, 'switchStatus']);
    Route::delete('/admin/users/{id}', [AdminController::class, 'delete']);
    Route::patch('/admin/users/{id}', [AdminController::class, 'restore']);
});
