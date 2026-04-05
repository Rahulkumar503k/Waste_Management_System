<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\ComplaintController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\WorkerController;

// Auth Routes
Route::get('/', function () {
    return view('landing');
});
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/signup', [AuthController::class, 'signup'])->name('signup.post');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

// Staff Login
Route::get('/staff-login', [StaffController::class, 'showLogin'])->name('staff.login');
Route::post('/staff-login', [StaffController::class, 'login'])->name('staff.login.post');

// User Routes
Route::middleware(['role:user'])->group(function () {
    Route::get('/user/dashboard', [ComplaintController::class, 'dashboard'])->name('user.dashboard');
    Route::get('/awareness', [ComplaintController::class, 'awareness'])->name('user.awareness');
    Route::get('/complaints/create', [ComplaintController::class, 'create'])->name('complaints.create');
    Route::post('/complaints', [ComplaintController::class, 'store'])->name('complaints.store');
    Route::get('/complaints/edit/{id}', [ComplaintController::class, 'edit'])->name('complaints.edit');
    Route::post('/complaints/update/{id}', [ComplaintController::class, 'update'])->name('complaints.update');
    Route::post('/complaints/cancel/{id}', [ComplaintController::class, 'cancel'])->name('complaints.cancel');
    Route::post('/complaints/feedback/{id}', [ComplaintController::class, 'submitFeedback'])->name('complaints.feedback');
});

// Admin Routes
Route::middleware(['role:admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::post('/admin/assign/{id}', [AdminController::class, 'assignWorker'])->name('admin.assign');
    Route::post('/admin/delete/{id}', [AdminController::class, 'deleteComplaint'])->name('admin.delete');
    Route::get('/admin/workers/create', [AdminController::class, 'createWorker'])->name('admin.worker.create');
    Route::post('/admin/workers/store', [AdminController::class, 'storeWorker'])->name('admin.worker.store');
});

// Worker Routes
Route::middleware(['role:worker'])->group(function () {
    Route::get('/worker/dashboard', [WorkerController::class, 'dashboard'])->name('worker.dashboard');
    Route::post('/worker/accept/{id}', [WorkerController::class, 'acceptTask'])->name('worker.accept');
    Route::post('/worker/start/{id}', [WorkerController::class, 'startTask'])->name('worker.start');
    Route::post('/worker/complete/{id}', [WorkerController::class, 'markCompleted'])->name('worker.complete');
});

