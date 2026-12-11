<?php

use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\SeminarController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/seminars');

Route::resource('seminars', SeminarController::class);
Route::resource('registrations', RegistrationController::class);
