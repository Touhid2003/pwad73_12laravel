<?php

use App\Http\Controllers\NotificationController;
use App\Http\Controllers\StudentController;
use App\Models\Student;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('notifications');
// });

Route::get('/create', [StudentController::class, 'create']);
Route::post('/students/create', [StudentController::class, 'add']);

// Route::resource('/students', StudentController::class);






Route::get('notification/{type}', [NotificationController::class, 'notification'])->name("notification");

