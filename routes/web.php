<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Front\HomeController;
use App\Http\Controllers\Front\DashboardController;
use App\Http\Controllers\Auth\SocialiteAuthController;


//-----------------------------------------------Home Routes------------------------------------------//
Route::get('/', [HomeController::class, 'index'])->name('home');




//-----------------------------------------------Dashboard For Students and Instructor Routes------------------------------------------//

Route::controller(DashboardController::class)->middleware('auth:web')->group(function () {
    Route::get('/user/dashboard', 'userDashboard')->middleware('checkRole:user')->name('user.dashboard');
    Route::get('/user/become-instructor', 'becomeInstructor')->middleware('checkRole:user')->name('user.become-instructor');
    Route::put('/user/become-instructor/{id}', 'updateInstructor')->name('user.update-instructor');
    Route::get('/instructor/dashboard', 'instructorDashboard')->middleware('checkRole:instructor')->name('instructor.dashboard');
});



//-----------------------------------------------Auth Routes------------------------------------------//
Route::name('socialite.')->group(function () {
    Route::get('/login/{provider}', [SocialiteAuthController::class, 'redirect'])->name('redirect');
    Route::get('/login/{provider}/callback', [SocialiteAuthController::class, 'callback'])->name('callback');
});
require __DIR__.'/auth.php';
require __DIR__.'/admin.php';

