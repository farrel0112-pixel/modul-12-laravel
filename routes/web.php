<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmployeeController;

Route::redirect('/', '/employees');

Route::resource('employees', EmployeeController::class);
