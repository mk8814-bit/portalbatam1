<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\WisatawanController;
use App\Http\Controllers\VendorController;
use App\Http\Controllers\SuperAdminController;
use App\Http\Controllers\TourGuideController;

// Auth Routes
Route::get('/', [AuthController::class, 'showLogin'])->name('home');
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Dashboard redirect
Route::get('/dashboard', [AuthController::class, 'dashboard'])->middleware('auth')->name('dashboard');

// Wisatawan Routes
Route::middleware(['auth', 'role:wisatawan'])->prefix('wisatawan')->name('wisatawan.')->group(function () {
    Route::get('/dashboard', [WisatawanController::class, 'dashboard'])->name('dashboard');
    Route::post('/favorite/{destination}', [WisatawanController::class, 'toggleFavorite'])->name('favorite');
    Route::post('/payment/{destination}', [WisatawanController::class, 'makePayment'])->name('payment');
    Route::post('/rating/{payment}', [WisatawanController::class, 'submitRating'])->name('rating');
    Route::get('/search', [WisatawanController::class, 'searchDestinations'])->name('search');
});

// Admin Routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::put('/payment/{payment}/status', [AdminController::class, 'updatePaymentStatus'])->name('payment.status');
    Route::put('/user/{user}', [AdminController::class, 'updateUser'])->name('user.update');
    Route::get('/report', [AdminController::class, 'getReport'])->name('report');
});

// Vendor Routes
Route::middleware(['auth', 'role:vendor'])->prefix('vendor')->name('vendor.')->group(function () {
    Route::get('/dashboard', [VendorController::class, 'dashboard'])->name('dashboard');
    Route::post('/payroll', [VendorController::class, 'createPayroll'])->name('payroll.create');
    Route::put('/payroll/{payroll}/pay', [VendorController::class, 'payPayroll'])->name('payroll.pay');
    Route::post('/attendance', [VendorController::class, 'addAttendance'])->name('attendance.add');
});

// Super Admin Routes
Route::middleware(['auth', 'role:super_admin'])->prefix('superadmin')->name('superadmin.')->group(function () {
    Route::get('/dashboard', [SuperAdminController::class, 'dashboard'])->name('dashboard');
    Route::put('/user/{user}/toggle', [SuperAdminController::class, 'toggleUserStatus'])->name('user.toggle');
    Route::delete('/user/{user}', [SuperAdminController::class, 'deleteUser'])->name('user.delete');
    Route::put('/user/{user}/role', [SuperAdminController::class, 'updateUserRole'])->name('user.role');
    Route::post('/user', [SuperAdminController::class, 'createUser'])->name('user.create');
    Route::post('/destination', [SuperAdminController::class, 'manageDestination'])->name('destination.create');
    Route::delete('/destination/{destination}', [SuperAdminController::class, 'deleteDestination'])->name('destination.delete');
});

// Tour Guide Routes
Route::middleware(['auth', 'role:tour_guide'])->prefix('tourguide')->name('tourguide.')->group(function () {
    Route::get('/dashboard', [TourGuideController::class, 'dashboard'])->name('dashboard');
    Route::put('/notification/{notification}/read', [TourGuideController::class, 'markNotificationRead'])->name('notification.read');
    Route::post('/notifications/read-all', [TourGuideController::class, 'markAllRead'])->name('notifications.readall');
});
