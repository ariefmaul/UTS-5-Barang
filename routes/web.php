<?php

use Illuminate\Support\Facades\Route;

Route::get('/', [\App\Http\Controllers\BarangController::class, 'index']);
