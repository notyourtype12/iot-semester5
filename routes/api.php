<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HistoryController;

Route::post('/sorting', [HistoryController::class, 'store']);
