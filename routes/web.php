<?php

use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\HostnameController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminUserController;

// ===================================
// Route Halaman Utama & Login
// ===================================
// Redirect default ke halaman login
Route::redirect('/', '/admin/login');

// Route Login
Route::get('admin/login', [AdminAuthController::class, 'showLoginForm'])->name('admin.login.form')->middleware('guest');
Route::post('admin/login', [AdminAuthController::class, 'login'])->name('admin.login');


// ===================================
// Route Admin Panel (Wajib Auth)
// ===================================
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    
    // Logout
    Route::post('logout', [AdminAuthController::class, 'logout'])->name('logout');

    // Dashboard
    Route::get('/dashboard', [HostnameController::class, 'dashboard'])->name('dashboard');
    
    // 1. Manajemen Admin (Route Resource)
    // Mencakup: index, create, store, edit, update, destroy
    Route::resource('users', AdminUserController::class)->except(['show']);

    // 2. Manajemen Hostname (Route Manual)
    // Catatan: Route ini sudah benar dan spesifik sesuai kebutuhan Anda.
    
    // List Hostname
    Route::get('/hostnames', [HostnameController::class, 'index'])->name('hostnames.index'); 
    
    // New Hostname
    Route::get('/hostnames/create', [HostnameController::class, 'create'])->name('hostnames.create');
    Route::post('/hostnames', [HostnameController::class, 'store'])->name('hostnames.store');

    // Change Hostname
    Route::get('/hostnames/{hostname}/edit', [HostnameController::class, 'edit'])->name('hostnames.edit');
    Route::put('/hostnames/{hostname}', [HostnameController::class, 'update'])->name('hostnames.update');
    
    // Hapus
    Route::delete('/hostnames/{hostname}', [HostnameController::class, 'destroy'])->name('hostnames.destroy');
});
