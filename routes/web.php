<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\ComplianceRuleController;
use App\Http\Controllers\Auth\LoginController;

Route::get('/', function () {
    return redirect()->route('expenses.index');
});

// Auth Routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'authenticate']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::middleware(['auth'])->group(function () {
    Route::get('/expenses', [ExpenseController::class, 'index'])->name('expenses.index');
    Route::post('/expenses', [ExpenseController::class, 'store'])->name('expenses.store');

    Route::get('/rules', [ComplianceRuleController::class, 'index'])->name('rules.index');
    Route::put('/rules/{rule}', [ComplianceRuleController::class, 'update'])->name('rules.update');
});
