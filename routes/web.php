<?php

use App\Http\Controllers\Auth\SocialiteAuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});





Route::get('/admin/dashboard', function () {
    return view('admin.dashboard');
})->name('admin.dashboard')->middleware('auth:admin');

Route::controller(DashboardController::class)->middleware('auth:web')->group(function () {
    Route::get('/user/dashboard', 'userDashboard')->middleware('checkRole:user')->name('user.dashboard');
    Route::get('/instructor/dashboard', 'instructorDashboard')->middleware('checkRole:instructor')->name('instructor.dashboard');
});

// Route::get('/user/dashboard', function () {
//     return view('user.dashboard');
// })->name('user.dashboard')->middleware(['auth:web','checkRole:user']);

// Route::get('/instructor/dashboard', function () {
//     return view('user.instructor-dashboard');
// })->name('instructor.dashboard')->middleware(['auth:web','checkRole:instructor']);


//-----------------------------------------------Auth Routes------------------------------------------//
Route::name('socialite.')->group(function () {
    Route::get('/login/{provider}', [SocialiteAuthController::class, 'redirect'])->name('redirect');
    Route::get('/login/{provider}/callback', [SocialiteAuthController::class, 'callback'])->name('callback');
});
require __DIR__.'/auth.php';
require __DIR__.'/admin.php';

