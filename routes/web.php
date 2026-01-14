<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\Auth\LoginController;
use App\Http\Controllers\Admin\Auth\RegisterController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\TagController;
use App\Http\Controllers\Admin\ShipmentController;
use App\Http\Controllers\Admin\ProductTagController;
use App\Http\Controllers\Admin\RestockHistoryController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Admin\VerificationRequestController;
use App\Http\Controllers\Admin\ProfileController;

Route::get('/', function () {
    return redirect()->route('admin.login');
});

Route::prefix('admin')->name('admin.')->group(function () {

    // Authentication
    Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('login', [LoginController::class, 'login'])->name('login.post');

    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('logout', [DashboardController::class, 'logout'])->name('logout');

    // Resources
    Route::resource('products', ProductController::class);

    // Users resource with additional ban/unban routes
    Route::resource('users', UserController::class);

    // ADD THESE BAN/UNBAN ROUTES AFTER THE RESOURCE ROUTE
    Route::post('users/{user}/ban', [UserController::class, 'ban'])->name('users.ban');
    Route::post('users/{user}/unban', [UserController::class, 'unban'])->name('users.unban');

    // Other resources
    Route::resource('categories', CategoryController::class);
    Route::resource('tags', TagController::class);
    Route::resource('shipments', ShipmentController::class);

    // Shipment additional routes
    Route::post('shipments/{shipment}/update-status', [ShipmentController::class, 'updateStatus'])
        ->name('shipments.updateStatus');

    Route::get('shipments/generate-order-number', [ShipmentController::class, 'generateOrderNumber'])
        ->name('shipments.generateOrderNumber');

    // Product tags
    Route::resource('product-tags', ProductTagController::class)->except(['show']);
    Route::post('product-tags/remove-by-attributes', [ProductTagController::class, 'removeByAttributes'])->name('product-tags.remove_by_attributes');

    // Other resources
    Route::resource('restock-histories', RestockHistoryController::class)->except(['edit', 'update']);
    Route::resource('payments', PaymentController::class);

    // Verification requests
    Route::resource('verification-requests', VerificationRequestController::class);
    Route::post('verification-requests/{verification_request}/approve', [VerificationRequestController::class, 'approve'])->name('verification-requests.approve');
    Route::post('verification-requests/{verification_request}/reject', [VerificationRequestController::class, 'reject'])->name('verification-requests.reject');

    // Profile Routes
    Route::middleware(['auth:admin'])->group(function () {
        Route::controller(ProfileController::class)->group(function () {
            Route::get('/profile', 'index')->name('profile');
            Route::put('/profile', 'update')->name('profile.update');
            Route::put('/profile/password', 'updatePassword')->name('profile.password');
            Route::post('/profile/avatar', 'updateAvatar')->name('profile.avatar');
            Route::delete('/profile/avatar', 'removeAvatar')->name('profile.avatar.remove');
        });
    });
});
