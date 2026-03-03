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
use App\Http\Controllers\Front\EnrolledCourseController;
use App\Http\Controllers\Front\OrderController;
use App\Http\Controllers\Front\PaymentController;
use App\Http\Controllers\Front\WithdrawController;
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
    Route::put('/instructor/profile/update-payout/{id}', 'updatePayout')->name('instructor.update-payout');
});

Route::get('/profile/enrollment', [EnrolledCourseController::class,'index'])->name('student.enrollment');
Route::get('/course-player/{slug}', [EnrolledCourseController::class,'show'])->name('student.course-player');

Route::get('/get-lesson-content', [EnrolledCourseController::class,'getLessonContent'])->name('student.lesson-content');
Route::post('/update-watch-history', [EnrolledCourseController::class,'updateWatchHistory'])->name('student.update-watch-history');
Route::post('/update-complete-lesson', [EnrolledCourseController::class,'updateCompleteLesson'])->name('student.update-complete-lesson');


// create course routes 
Route::middleware('auth:web')->prefix('instructor/dashboard')->name('instructor.')->group(function () {
    Route::resource('courses', CourseController::class)->except(['show']);
});
//****************************  Order Routes *************************************//

Route::get('/instructor/dashboard/orders',[OrderController::class,'index'])->name('instructor.orders');

//****************************  withdraw Routes *************************************//
Route::get('/instructor/dashboard/withdraw',[WithdrawController::class,'index'])->name('instructor.withdraw');
Route::get('/instructor/dashboard/withdraw/create',[WithdrawController::class,'create'])->name('instructor.withdraw.create');
Route::post('/instructor/dashboard/withdraw/store',[WithdrawController::class,'store'])->name('instructor.withdraw.store');


Route::group(['prefix' => 'laravel-filemanager', 'middleware' => ['web']], function () {
    Lfm::routes();
});

//****************************  Show the courses page in website Routes *************************************//

Route::resource('course-page', CoursePageController::class);

//****************************  Cart Routes *************************************//
Route::middleware('auth:web')->group(function () {
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::get('/checkout', CheckoutController::class)->name('checkout');
});

Route::prefix('paybal')->name('paypal.')->group(function () {
    Route::get('payment', [PaymentController::class, 'payWithPaypal'])->name('payment');
    Route::get('success', [PaymentController::class, 'paybalSuccess'])->name('success');
    Route::get('cancel', [PaymentController::class, 'paybalCancel'])->name('cancel');
});


// stripe 
Route::prefix('stripe')->name('stripe.')->group(function () {
    Route::get('payment', [PaymentController::class, 'payWithStripe'])->name('payment');
    Route::get('success', [PaymentController::class, 'stripeSuccess'])->name('success');
    Route::get('cancel', [PaymentController::class, 'stripeCancel'])->name('cancel');
});


//-----------------------------------------------Auth Routes------------------------------------------//
Route::name('socialite.')->group(function () {
    Route::get('/login/{provider}', [SocialiteAuthController::class, 'redirect'])->name('redirect');
    Route::get('/login/{provider}/callback', [SocialiteAuthController::class, 'callback'])->name('callback');
});
require __DIR__ . '/auth.php';
require __DIR__ . '/admin.php';
