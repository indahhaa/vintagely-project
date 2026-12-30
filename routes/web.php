<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BaleController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\PosController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SettingController;
use App\Http\Middleware\EnsureOwnerRole;
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => view('welcome'))->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/inventory', [ItemController::class, 'index'])->name('inventory.index');
    Route::post('/inventory', [ItemController::class, 'store'])->name('inventory.store');
    Route::post('/inventory/publish-drafts', [ItemController::class, 'publishDrafts'])->name('inventory.publish');
    Route::patch('/inventory/{item}/toggle-booked', [ItemController::class, 'toggleBooked'])->name('inventory.book');
    Route::patch('/inventory/{item}/mark-defect', [ItemController::class, 'markDefect'])->name('inventory.defect');
    Route::patch('/inventory/{item}', [ItemController::class, 'update'])->name('inventory.update');
    Route::delete('/inventory/{item}', [ItemController::class, 'destroy'])->name('inventory.destroy');

    Route::get('/bales', [BaleController::class, 'index'])->name('bales.index');
    Route::post('/bales', [BaleController::class, 'store'])->name('bales.store');
    Route::patch('/bales/{bale}', [BaleController::class, 'update'])->name('bales.update');
    Route::delete('/bales/{bale}', [BaleController::class, 'destroy'])->name('bales.destroy');

    Route::get('/pos', [PosController::class, 'index'])->name('pos.index');
    Route::post('/pos', [PosController::class, 'store'])->name('pos.store');
    Route::delete('/pos/{sale}', [PosController::class, 'destroy'])->name('pos.destroy');

    Route::get('/expenses', [ExpenseController::class, 'index'])->name('expenses.index');
    Route::post('/expenses', [ExpenseController::class, 'store'])->name('expenses.store');
    Route::delete('/expenses/{expense}', [ExpenseController::class, 'destroy'])->name('expenses.destroy');

    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/export-csv', [ReportController::class, 'exportCsv'])->name('reports.csv');

    Route::middleware([EnsureOwnerRole::class])->group(function () {
        Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
        Route::patch('/settings/channels/{channel}', [SettingController::class, 'updateChannel'])->name('settings.channels.update');
    });
});