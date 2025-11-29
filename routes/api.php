<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\{
    ClientApiController,
    EmployeeApiController,
    ServiceApiController,
    ContactController,
    SettingApiController
};

Route::get('/employees', [EmployeeApiController::class, 'index']);
Route::get('/clients', [ClientApiController::class, 'index']);
Route::get('/services', [ServiceApiController::class, 'index']);
Route::get('/settings', [SettingApiController::class, 'index']);
Route::post('/contact', [ContactController::class, 'send']);
