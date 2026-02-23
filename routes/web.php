<?php

use UniSharp\LaravelFilemanager\Lfm;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Front\HomeController;
use App\Http\Controllers\Front\CourseController;
use App\Http\Controllers\Front\ProfileController;
use App\Http\Controllers\Front\DashboardController;
use App\Http\Controllers\Auth\SocialiteAuthController;
use App\Http\Controllers\Front\CartController;
use App\Http\Controllers\Front\CheckoutController;
use App\Http\Controllers\Front\CourseChapterController;
use App\Http\Controllers\Front\CoursePageController;
use App\Http\Controllers\Front\PaymentController;
use App\Models\Cart;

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

Route::middleware('auth:web')->prefix('instructor/dashboard')->name('instructor.')->group(function () {
    Route::resource('courses', CourseController::class)->except(['show']);
    // Route::post('courses-chapter/{id}', [CourseChapterController::class, 'store'])->name('courses-chapter.store');

});


Route::group(['prefix' => 'laravel-filemanager', 'middleware' => ['web']], function () {
    Lfm::routes();
});

Route::resource('course-page',CoursePageController::class);

// Cart View 
Route::middleware('auth:web')->group(function () {
    Route::get('/cart',[ CartController::class,'index'])->name('cart.index');
    Route::get('/checkout',CheckoutController::class)->name('checkout');
});

Route::get('paybal/payment', [PaymentController::class, 'payWithPaypal'])->name('paypal.payment');
Route::get('paypal/success', [PaymentController::class, 'paybalSuccess'])->name('paypal.success');
Route::get('paypal/cancel', [PaymentController::class, 'paybalCancel'])->name('paypal.cancel');

// stripe 
Route::get('stripe/payment', [PaymentController::class, 'payWithStripe'])->name('stripe.payment');
Route::get('stripe/success', [PaymentController::class, 'stripeSuccess'])->name('stripe.success');
Route::get('stripe/cancel', [PaymentController::class, 'stripeCancel'])->name('stripe.cancel');

//-----------------------------------------------Auth Routes------------------------------------------//
Route::name('socialite.')->group(function () {
    Route::get('/login/{provider}', [SocialiteAuthController::class, 'redirect'])->name('redirect');
    Route::get('/login/{provider}/callback', [SocialiteAuthController::class, 'callback'])->name('callback');
});
require __DIR__.'/auth.php';
require __DIR__.'/admin.php';

