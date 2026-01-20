<?php

use App\Http\Controllers\Auth\SocialiteAuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Front\HomeController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;


//-----------------------------------------------Home Routes------------------------------------------//
Route::get('/', [HomeController::class, 'index'])->name('home');


Route::get('/admin/dashboard', function () {
    return view('admin.dashboard');
})->name('admin.dashboard')->middleware('auth:admin');

//-----------------------------------------------Dashboard For Students and Instructor Routes------------------------------------------//

Route::controller(DashboardController::class)->middleware('auth:web')->group(function () {
    Route::get('/user/dashboard', 'userDashboard')->middleware('checkRole:user')->name('user.dashboard');
    Route::get('/instructor/dashboard', 'instructorDashboard')->middleware('checkRole:instructor')->name('instructor.dashboard');
});



//-----------------------------------------------Auth Routes------------------------------------------//
Route::name('socialite.')->group(function () {
    Route::get('/login/{provider}', [SocialiteAuthController::class, 'redirect'])->name('redirect');
    Route::get('/login/{provider}/callback', [SocialiteAuthController::class, 'callback'])->name('callback');
});
require __DIR__.'/auth.php';
require __DIR__.'/admin.php';

