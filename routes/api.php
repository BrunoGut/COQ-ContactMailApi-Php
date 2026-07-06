<?php

use App\Http\Controllers\ContactMailController;
use Illuminate\Support\Facades\Route;

Route::post('/contact/mail', [ContactMailController::class, 'send'])
    ->middleware('throttle:5,1');
