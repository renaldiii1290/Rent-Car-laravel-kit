<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{HomeController,CarController,BookingController,AdminAuthController};
Route::get('/',[HomeController::class,'index'])->name('home');
Route::get('/mobil',[CarController::class,'index'])->name('cars.index');
Route::get('/mobil/{car:slug}/pesan',[CarController::class,'show'])->name('cars.book');
Route::post('/mobil/{car:slug}/pesan',[BookingController::class,'store'])->name('bookings.store');
Route::get('/booking/{booking}/berhasil',[BookingController::class,'success'])->name('booking.success');
Route::prefix('admin')->name('admin.')->group(function(){Route::get('/login',[AdminAuthController::class,'form'])->name('login');Route::post('/login',[AdminAuthController::class,'login'])->name('login.submit');Route::middleware(\App\Http\Middleware\AdminOnly::class)->group(function(){Route::post('/logout',[AdminAuthController::class,'logout'])->name('logout');Route::get('/',[AdminAuthController::class,'dashboard'])->name('dashboard');Route::get('/mobil',[CarController::class,'adminIndex'])->name('cars');Route::post('/mobil',[CarController::class,'store'])->name('cars.store');Route::put('/mobil/{car}',[CarController::class,'update'])->name('cars.update');Route::delete('/mobil/{car}',[CarController::class,'destroy'])->name('cars.destroy');Route::get('/booking',[BookingController::class,'adminIndex'])->name('bookings');Route::patch('/booking/{booking}',[BookingController::class,'updateStatus'])->name('bookings.status');});});
