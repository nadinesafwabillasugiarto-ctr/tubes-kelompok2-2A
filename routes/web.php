<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DepositController;
use App\Http\Controllers\RedemptionController;
use App\Http\Controllers\WasteCategoryController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (! auth()->check()) {
        return redirect()->route('login');
    }

    return view('dashboard');
})->name('dashboard');

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::resource('waste-categories', WasteCategoryController::class)->except(['show']);

    Route::get('/deposits', [DepositController::class, 'index'])->name('deposits.index');
    Route::get('/deposits/create', [DepositController::class, 'create'])->name('deposits.create');
    Route::post('/deposits', [DepositController::class, 'store'])->name('deposits.store');

    Route::get('/redemptions', [RedemptionController::class, 'index'])->name('redemptions.index');
    Route::post('/redemptions', [RedemptionController::class, 'store'])->name('redemptions.store');
    Route::delete('/redemptions/{redemption}', [RedemptionController::class, 'destroy'])->name('redemptions.destroy');

    Route::post('/reward-items', [RedemptionController::class, 'storeItem'])->name('reward-items.store');
    Route::delete('/reward-items/{rewardItem}', [RedemptionController::class, 'destroyItem'])->name('reward-items.destroy');
});