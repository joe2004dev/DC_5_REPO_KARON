<?php

use App\Http\Controllers\ComplaintController;
use Illuminate\Support\Facades\Route;

Route::get('/complaints', [ComplaintController::class, 'apiIndex']);
Route::get('/complaints/summary', [ComplaintController::class, 'apiSummary']);
