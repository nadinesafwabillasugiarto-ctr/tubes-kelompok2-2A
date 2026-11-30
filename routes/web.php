<?php

use App\Http\Controllers\DepositController;
use App\Http\Controllers\WasteCategoryController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('dashboard');
})->name('dashboard');

Route::resource('waste-categories', WasteCategoryController::class)->except(['show']);

Route::get('/deposits', [DepositController::class, 'index'])->name('deposits.index');
Route::get('/deposits/create', [DepositController::class, 'create'])->name('deposits.create');
Route::post('/deposits', [DepositController::class, 'store'])->name('deposits.store');

// Placeholder sementara menunggu PR modul penukaran poin (Titania)
Route::get('/redemptions', fn () => view('dashboard'))->name('redemptions.index');

Route::middleware('auth')->group(function () {
    Route::get('/redemptions', [RedemptionController::class, 'index'])->name('redemptions.index');
    Route::post('/redemptions', [RedemptionController::class, 'store'])->name('redemptions.store');
    Route::delete('/redemptions/{redemption}', [RedemptionController::class, 'destroy'])->name('redemptions.destroy');
});