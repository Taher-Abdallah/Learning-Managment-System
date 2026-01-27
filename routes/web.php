<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Front\HomeController;
use App\Http\Controllers\Front\ProfileController;
use App\Http\Controllers\Front\DashboardController;
use App\Http\Controllers\Auth\SocialiteAuthController;


//-----------------------------------------------Home Routes------------------------------------------//
Route::get('/', [HomeController::class, 'index'])->name('home');

//-----------------------------------------------Dashboard For Students and Instructor Routes------------------------------------------//

Route::controller(DashboardController::class)->middleware('auth:web')->group(function () {
    //  Dashboard Routes 
    Route::get('/user/dashboard', 'userDashboard')->middleware('checkRole:user')->name('user.dashboard');
    Route::get('/instructor/dashboard', 'instructorDashboard')->middleware('checkRole:instructor')->name('instructor.dashboard');

    //**************************** become-instructor Routes *************************************//
    Route::get('/user/become-instructor', 'becomeInstructor')->middleware('checkRole:user')->name('user.become-instructor');
    Route::put('/user/become-instructor/{id}', 'updateInstructor')->name('user.update-instructor');
});

//****************************  Update-Profile Routes *************************************//

Route::controller(ProfileController::class)->middleware('auth:web')->group(function () {
    Route::get('/profile', 'index')->name('student.profile');
    Route::get('/instructor/profile', 'instructorProfile')->name('instructor.profile');
    Route::put('/profile/update/{id}', 'update')->name('student.update');
    Route::put('/user/profile/update-password/{id}', 'updatePassword')->name('student.update-password');
    Route::put('/user/profile/update-social/{id}', 'updateSocial')->name('student.update-social');
});





//-----------------------------------------------Auth Routes------------------------------------------//
Route::name('socialite.')->group(function () {
    Route::get('/login/{provider}', [SocialiteAuthController::class, 'redirect'])->name('redirect');
    Route::get('/login/{provider}/callback', [SocialiteAuthController::class, 'callback'])->name('callback');
});
require __DIR__.'/auth.php';
require __DIR__.'/admin.php';

