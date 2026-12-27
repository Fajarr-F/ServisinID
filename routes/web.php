<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\TechnicianController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicController::class,'index'])->name('home');
Route::post('/orders', [PublicController::class,'store'])->name('orders.store');

Route::get('/login',[AuthController::class,'loginForm'])->name('login');
Route::post('/login',[AuthController::class,'login']);
Route::post('/logout',[AuthController::class,'logout'])->middleware('auth')->name('logout');

Route::middleware(['auth','role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', fn () => redirect()->route('admin.dashboard'));
    Route::get('/dashboard',[AdminController::class,'dashboard'])->name('dashboard');
    Route::get('/incoming',[AdminController::class,'incoming'])->name('incoming');
    Route::post('/orders/{order}/forward',[AdminController::class,'forward'])->name('orders.forward');
    Route::get('/workshop',[AdminController::class,'workshop'])->name('workshop');
    Route::get('/orders/{order}/estimate-whatsapp',[AdminController::class,'estimateWhatsApp'])->name('orders.estimate-whatsapp');
    Route::post('/orders/{order}/approve',[AdminController::class,'approve'])->name('orders.approve');
    Route::post('/orders/{order}/cancel',[AdminController::class,'cancel'])->name('orders.cancel');
    Route::get('/services',[AdminController::class,'services'])->name('services');
    Route::post('/services',[AdminController::class,'storeService'])->name('services.store');
    Route::put('/services/{service}',[AdminController::class,'updateService'])->name('services.update');
    Route::delete('/services/{service}',[AdminController::class,'destroyService'])->name('services.destroy');
    Route::get('/technicians',[AdminController::class,'technicians'])->name('technicians');
    Route::post('/technicians',[AdminController::class,'storeTechnician'])->name('technicians.store');
    Route::put('/technicians/{user}',[AdminController::class,'updateTechnician'])->name('technicians.update');
    Route::delete('/technicians/{user}',[AdminController::class,'destroyTechnician'])->name('technicians.destroy');
    Route::get('/report',[AdminController::class,'report'])->name('report');
    Route::get('/orders/{order}/invoice-whatsapp',[AdminController::class,'invoiceWhatsApp'])->name('orders.invoice-whatsapp');
});

Route::middleware(['auth','role:teknisi'])->prefix('teknisi')->name('teknisi.')->group(function () {
    Route::get('/', fn () => redirect()->route('teknisi.dashboard'));
    Route::get('/dashboard',[TechnicianController::class,'dashboard'])->name('dashboard');
    Route::post('/orders/{order}/take',[TechnicianController::class,'take'])->name('orders.take');
    Route::post('/orders/{order}/complete-onsite',[TechnicianController::class,'completeOnsite'])->name('orders.complete-onsite');
    Route::post('/orders/{order}/workshop',[TechnicianController::class,'workshop'])->name('orders.workshop');
    Route::post('/orders/{order}/complete-workshop',[TechnicianController::class,'completeWorkshop'])->name('orders.complete-workshop');
    Route::get('/report',[TechnicianController::class,'report'])->name('report');
    Route::get('/slip-gaji',[TechnicianController::class,'salarySlip'])->name('salary-slip');
});
