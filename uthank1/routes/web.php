<?php

use App\Http\Controllers\DebtorController;
use App\Http\Controllers\LoanController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('debtors', DebtorController::class)->only(['index', 'show']);
Route::get('/loans', [LoanController::class, 'index'])->name('loans.index');
