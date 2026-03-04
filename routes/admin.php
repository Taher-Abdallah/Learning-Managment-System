<?php

use App\Http\Controllers\Admin\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Admin\Auth\ConfirmablePasswordController;
use App\Http\Controllers\Admin\Auth\EmailVerificationNotificationController;
use App\Http\Controllers\Admin\Auth\EmailVerificationPromptController;
use App\Http\Controllers\Admin\Auth\NewPasswordController;
use App\Http\Controllers\Admin\Auth\PasswordController;
use App\Http\Controllers\Admin\Auth\PasswordResetLinkController;
use App\Http\Controllers\Admin\Auth\RegisteredUserController;
use App\Http\Controllers\Admin\Auth\VerifyEmailController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CertificateBuilderController;
use App\Http\Controllers\Admin\CourseController;
use App\Http\Controllers\Admin\CourseLanguageController;
use App\Http\Controllers\Admin\CourseLevelController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\HeroController;
use App\Http\Controllers\Admin\InstructorRequestController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\PaymentSettingController;
use App\Http\Controllers\Admin\PayoutGatewayController;
use App\Http\Controllers\Admin\PayoutRequestController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\SubCategoryController;
use App\Models\CertificateBuilder;
use Illuminate\Support\Facades\Route;

Route::name('admin.')->prefix('admin')->group(function () {
    
Route::middleware('guest:admin')->group(function () {
    // Route::get('register', [RegisteredUserController::class, 'create'])
    //     ->name('register');

    // Route::post('register', [RegisteredUserController::class, 'store']);

    Route::get('login', [AuthenticatedSessionController::class, 'create'])
        ->name('login');

    Route::post('login', [AuthenticatedSessionController::class, 'store'])
        ->name('login.store');

    Route::get('forgot-password', [PasswordResetLinkController::class, 'create'])
        ->name('password.request');

    Route::post('forgot-password', [PasswordResetLinkController::class, 'store'])
        ->name('password.email');

    Route::get('reset-password/{token}', [NewPasswordController::class, 'create'])
        ->name('password.reset');

    Route::post('reset-password', [NewPasswordController::class, 'store'])
        ->name('password.store');
});

Route::middleware('auth:admin')->group(function () {
    // Route::get('verify-email', EmailVerificationPromptController::class)
    //     ->name('verification.notice');

    // Route::get('verify-email/{id}/{hash}', VerifyEmailController::class)
    //     ->middleware(['signed', 'throttle:6,1'])
    //     ->name('verification.verify');

    // Route::post('email/verification-notification', [EmailVerificationNotificationController::class, 'store'])
    //     ->middleware('throttle:6,1')
    //     ->name('verification.send');

    Route::get('confirm-password', [ConfirmablePasswordController::class, 'show'])
        ->name('password.confirm');

    Route::post('confirm-password', [ConfirmablePasswordController::class, 'store']);

    Route::put('password', [PasswordController::class, 'update'])->name('password.update');

    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
        ->name('logout');
});
});




Route::middleware('auth:admin')->prefix('admin')->name('admin.')->group(function () {

        //######################### Admin Dashboard Routes ############################
        Route::get('/dashboard', DashboardController::class)->name('dashboard');

        //######################### Instructor Request Routes ############################
        Route::get('/instructor-request', [InstructorRequestController::class, 'index'])->name('instructor-request');
        Route::get('/instructor-request/download-document/{id}', [InstructorRequestController::class, 'download'])->name('instructor-request.download');
        Route::put('/instructor-request/update-status/{id}', [InstructorRequestController::class, 'update'])->name('instructor-request.update');

        //######################### Course Language Routes ############################
        Route::resource('course-language', CourseLanguageController::class);

        //######################### Course Level Routes ############################
        Route::resource('course-level', CourseLevelController::class);

        //######################### Course Category Routes ############################
        Route::resource('categories', CategoryController::class);
        Route::get('categories/{category}/sub-categories', [SubCategoryController::class, 'index'])->name('sub-categories.index');

        //######################### Course Routes ############################
        Route::resource('courses',CourseController::class);

        Route::get('payment-settings', [PaymentSettingController::class, 'index'])->name('payment-settings.index');
        Route::put('payment-settings/update', [PaymentSettingController::class, 'update'])->name('payment-settings.update');
        Route::put('stripe-settings/update', [PaymentSettingController::class, 'updateStripe'])->name('stripe-settings.update');

        // Order Routes 
        Route::prefix('orders')->name('orders.')->group(function () {
            Route::get('/', [OrderController::class, 'index'])->name('index');
            Route::get('/{order}/show', [OrderController::class, 'show'])->name('show');
        });

        //Settings Routes
        Route::prefix('settings')->name('settings.')->group(function () {
            Route::get('/', [SettingController::class, 'index'])->name('index');
            Route::put('/update', [SettingController::class, 'update'])->name('update');

            Route::get('/instrctor-commission', [SettingController::class, 'instructorCommission'])->name('instructor-commission.index');
            Route::put('/instrctor-commission/update', [SettingController::class, 'updateInstructorCommission'])->name('instructor-commission.update');
        });

        // payout settings routes
        Route::resource('payout-settings', PayoutGatewayController::class);

        // Payout Request Routes
        Route::get('/payout-request', [PayoutRequestController::class, 'index'])->name('payout-request.index');
        Route::get('/payout-request/show/{withdraw}', [PayoutRequestController::class, 'show'])->name('payout-request.show');
        Route::put('/payout-request/update-status/{withdraw}', [PayoutRequestController::class, 'update'])->name('payout-request.update');

        //Certificate Routes
         Route::get('/certificate', [CertificateBuilderController::class, 'index'])->name('certificates.index');
         Route::post('/certificate/update', [CertificateBuilderController::class, 'update'])->name('certificates.update');

         Route::resource('hero', HeroController::class);




    }
);