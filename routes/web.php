<?php

use App\Http\Controllers\Admin\AdminSubscriptionController;
use App\Http\Controllers\Admin\AdminTransactionController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PlanController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\User\CardController;
use App\Http\Controllers\User\CheckoutController;
use App\Http\Controllers\User\DashboardController as UserDashboardController;
use App\Http\Controllers\User\PocketController;
use App\Http\Controllers\User\StatsController;
use App\Http\Controllers\User\SubscriptionController;
use App\Http\Controllers\User\TransactionController;
use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

//Routes Admin

Route::get('/admin/home', [DashboardController::class, 'index'])->name('admin.home')->middleware(['auth', 'verified']);
Route::resource('/admin/plan', PlanController::class)->middleware(['auth', 'verified']);
Route::get('/admin/subscription', [AdminSubscriptionController::class, 'index'])->name('admin.subscription')->middleware(['auth', 'verified']);
Route::get('/admin/subscription/{item}', [AdminSubscriptionController::class, 'show'])->name('admin.subscription.show')->middleware(['auth', 'verified']);
Route::get('/admin/subscription/disable/{item}', [AdminSubscriptionController::class, 'disable'])->name('admin.subscription.disable')->middleware(['auth', 'verified']);
Route::get('/admin/subscription/enable/{item}', [AdminSubscriptionController::class, 'enable'])->name('admin.subscription.enable')->middleware(['auth', 'verified']);
Route::get('/admin/users', [UserController::class, 'index'])->name('admin.user')->middleware(['auth', 'verified']);
Route::get('/admin/transaction', [AdminTransactionController::class, 'index'])->name('admin.transaction')->middleware(['auth', 'verified']);


//Routes User
Route::get('/home', [UserDashboardController::class, 'index'])->name('user.home')->middleware(['auth', 'verified']);
Route::get('/stats', [StatsController::class, 'index'])->name('user.stats')->middleware(['auth', 'verified']);
Route::get('/subscription', [SubscriptionController::class, 'index'])->name('user.subscription')->middleware(['auth', 'verified']);
Route::resource('/card', CardController::class)->middleware(['auth', 'verified']);
Route::resource('/pocket', PocketController::class)->middleware(['auth', 'verified']);
Route::resource('/transaction', TransactionController::class)->middleware(['auth', 'verified']);

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('settings.profile');
    Volt::route('settings/password', 'settings.password')->name('settings.password');
    Volt::route('settings/appearance', 'settings.appearance')->name('settings.appearance');
});

//Routes CHECKOUT
Route::get('/checkout/plan/{plan}', [CheckoutController::class, 'checkout'])->name('plan.checkout')->middleware(['auth', 'verified']);

Route::get('/checkout/success', [CheckoutController::class, 'success'])->name('plan.checkout.success')->middleware(['auth', 'verified']);
Route::get('/checkout/cancel', [CheckoutController::class, 'cancel'])->name('plan.checkout.cancel')->middleware(['auth', 'verified']);

require __DIR__ . '/auth.php';
