<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\MpesaController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\InterestController;
use App\Http\Controllers\LivestockController;
use App\Http\Controllers\Admin\BreedController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\BuyerDashboardController;
use App\Http\Controllers\Admin\SafetyTipController;
use App\Http\Controllers\SellerDashboardController;
use App\Http\Controllers\TransporterDashboardController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Frontend
// Frontend
Route::get('/', [FrontendController::class, 'index'])->name('home');
Route::get('/search', [FrontendController::class, 'search'])->name('search');

// Livestock routes
Route::get('/livestock/{id}', [FrontendController::class, 'show'])->name('livestock.show');


// =====================
// Role-based Dashboards
// =====================
Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/buyer/dashboard', [BuyerDashboardController::class, 'index'])
        ->name('buyer.dashboard');

    Route::get('/seller/dashboard', [SellerDashboardController::class, 'index'])
        ->name('seller.dashboard');

    Route::get('/transporter/dashboard', [TransporterDashboardController::class, 'index'])
        ->name('transporter.dashboard');

    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])
        ->name('admin.dashboard');

    // Default dashboard route redirecting by role
    Route::get('/dashboard', function () {
        $user = auth()->user();
        return redirect()->route(match ($user->role->name) {
            'admin' => 'admin.dashboard',
            'seller' => 'seller.dashboard',
            'transporter' => 'transporter.dashboard',
            default => 'buyer.dashboard',
        });
    })->name('dashboard');
});

// =====================
// Profile Management
// =====================
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// =====================
// Admin Routes (Protected)
// =====================
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    // Category CRUD
    Route::resource('categories', CategoryController::class);

    // Livestock CRUD
    Route::resource('livestocks', LivestockController::class);

    // breeds
    Route::resource('breeds', BreedController::class);
    // users
    Route::resource('users', UserController::class);

    // tips
     Route::resource('safetytips', SafetyTipController::class);

     //  show interests
     Route::get('/interests', [InterestController::class, 'index'])->name('interests.index');

   
});

// Auth scaffolding (Breeze / Jetstream)
require __DIR__ . '/auth.php';




Route::middleware(['auth'])->group(function() {
    Route::post('/interests', [InterestController::class, 'store'])->name('interests.store');
     Route::get('/transporter/requests', [InterestController::class, 'transporterindex'])->name('transporter.requests');
    

});


Route::post('/mpesa/stkpush', [MpesaController::class, 'initiateStkPush'])
    ->name('mpesa.stk.push');
Route::post('/mpesa/callback', [MpesaController::class, 'callback'])
    ->name('mpesa.callback');
Route::middleware('auth' )->prefix('admin')->name('admin.')->group(function() {
    Route::resource('payments', PaymentController::class);
});
