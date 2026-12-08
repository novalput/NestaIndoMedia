<?php

declare(strict_types=1);

use App\Http\Controllers\Web\CustomerController;
use Illuminate\Support\Facades\Route;

Route::get('/', [CustomerController::class, 'index'])->name('customers.home');
Route::get('/customers', [CustomerController::class, 'index'])->name('customers.index');
