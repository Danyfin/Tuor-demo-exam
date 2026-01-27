<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TourController;
use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\UserMiddleware;
use Illuminate\Support\Facades\Route;

Route::get('/', [TourController::class, 'index'])->name('welcome');

Route::get('/dashboard', [OrderController::class, 'index']
)->middleware(['auth', 'verified'])->name('dashboard');


Route::middleware(UserMiddleware::class)->group(function () {

    Route::get('/orders/{tour}/create', [OrderController::class, 'create'])->name('orders.create');
    Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');

    // Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    // Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    // Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(AdminMiddleware::class)->group(function () {

  
    Route::get('/admin', [AdminController::class, 'index'])->name('admin.index');

});

require __DIR__.'/auth.php';
