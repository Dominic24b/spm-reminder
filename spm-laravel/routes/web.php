<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\TestController;
use App\Http\Controllers\ReminderController;

Route::get('/', [HomeController::class, 'index'])->name('index');
Route::get('/dashboard', [HomeController::class, 'dashboard'])->name('dashboard');
Route::get('/onboarding1', [HomeController::class, 'onboarding1'])->name('onboarding1');
Route::get('/onboarding2', [HomeController::class, 'onboarding2'])->name('onboarding2');
Route::get('/login', [HomeController::class, 'login'])->name('login');
Route::get('/select-type', [HomeController::class, 'selectType'])->name('select-type');
Route::get('/spm-details', [HomeController::class, 'spmDetails'])->name('spm-details');
Route::get('/upload-documents', [HomeController::class, 'uploadDocuments'])->name('upload-documents');
Route::get('/spm-list', [HomeController::class, 'spmList'])->name('spm-list');
Route::get('/history', [HomeController::class, 'history'])->name('history');
Route::get('/profile', [HomeController::class, 'profile'])->name('profile');
Route::post('/profile', [HomeController::class, 'updateProfile'])->name('profile.update');
Route::post('/profile/notifications', [HomeController::class, 'updateNotifications'])->name('profile.notifications.update');
Route::get('/register', [HomeController::class, 'register'])->name('register');
Route::get('/test', [TestController::class, 'test'])->name('test');

// SPM Creation routes
Route::get('/spm/create/{type}', [HomeController::class, 'createSpm'])->name('spm.create');

// Reminder routes
Route::post('/reminder/kirim-semua', [ReminderController::class, 'kirimSemua'])->name('reminder.kirimSemua');
Route::post('/reminder/kirim-individual/{employeeId}', [ReminderController::class, 'kirimIndividual'])->name('reminder.kirimIndividual');
Route::post('/update-phone', [ReminderController::class, 'updatePhone'])->name('update.phone');
