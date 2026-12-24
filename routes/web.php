<?php

use App\Http\Controllers\CustomerController;
use App\Http\Controllers\PalletTransactionController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/customers');

Route::resource('customers', CustomerController::class)->except(['show']);

Route::resource('transactions', PalletTransactionController::class)
    ->only(['index', 'create', 'store', 'destroy']);
