<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ServiceController as AdminServiceController;
use App\Http\Controllers\Admin\MessageController as AdminMessageController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\User\HomeController;
use App\Http\Controllers\User\ServiceController as UserServiceController;
use App\Http\Controllers\User\OrderController as UserOrderController;
use App\Http\Controllers\ContactController;
use Illuminate\Support\Facades\Route;

// User Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', function () { return view('user.about'); })->name('about');
Route::get('/services', [UserServiceController::class, 'index'])->name('services');
Route::get('/explore-services', [UserServiceController::class, 'explore'])->name('explore.services');
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

// Service Detail Pages
Route::get('/tarpaulin-canvas', function () { return view('user.tarpaulin-canvas'); })->name('tarpaulin.canvas');
Route::get('/plaques', function () { return view('user.plaques'); })->name('plaques');
Route::get('/photo-print', function () { return view('user.photo-print'); })->name('photo.print');
Route::get('/stickers', function () { return view('user.stickers'); })->name('stickers');
Route::get('/full-sublimation', function () { return view('user.full-sublimation'); })->name('full.sublimation');
Route::get('/logout-page', function () { return view('user.logout'); })->name('logout.page')->middleware('auth');

// Sizes & Dimension Pages
Route::get('/sizes-dimension', function () { return view('user.sizes-dimension', ['serviceId' => request('service_id', 1)]); })->name('sizes.dimension');
Route::get('/sizes-dimension-plaques', function () { return view('user.sizes-dimension-plaques', ['serviceId' => request('service_id', 2)]); })->name('sizes.dimension.plaques');
Route::get('/sizes-dimension-photo-print', function () { return view('user.sizes-dimension-photo-print', ['serviceId' => request('service_id', 3)]); })->name('sizes.dimension.photo');
Route::get('/sizes-dimension-stickers', function () { return view('user.sizes-dimension-stickers', ['serviceId' => request('service_id', 4)]); })->name('sizes.dimension.stickers');
Route::get('/sizes-dimension-full-sublimation', function () { return view('user.sizes-dimension-full-sublimation', ['serviceId' => request('service_id', 5)]); })->name('sizes.dimension.sublimation');

// Authenticated User Routes
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // User Orders
    Route::get('/order-form', [UserOrderController::class, 'create'])->name('order.form');
    Route::post('/order-form', [UserOrderController::class, 'store'])->name('order.store');
    Route::get('/order-history', [UserOrderController::class, 'index'])->name('order.history');
});

// Admin Routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/recent-activity', function () { return view('admin.recent-activity'); })->name('recent.activity');
    
    // Orders
    Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
    Route::get('/orders/{order}/edit', [AdminOrderController::class, 'edit'])->name('orders.edit');
    Route::patch('/orders/{order}', [AdminOrderController::class, 'update'])->name('orders.update');
    Route::delete('/orders/{order}', [AdminOrderController::class, 'destroy'])->name('orders.destroy');
    
    // Services
    Route::resource('services', AdminServiceController::class);
    
    // Messages
    Route::get('/messages', [AdminMessageController::class, 'index'])->name('messages.index');
    Route::patch('/messages/{message}/read', [AdminMessageController::class, 'markAsRead'])->name('messages.read');
    Route::delete('/messages/{message}', [AdminMessageController::class, 'destroy'])->name('messages.destroy');
    
    // Settings (User Management)
    Route::get('/settings', [UserController::class, 'index'])->name('settings.index');
    Route::get('/users/{user}', [UserController::class, 'show'])->name('users.show');
    Route::patch('/users/{user}/role', [UserController::class, 'updateRole'])->name('users.updateRole');
});

// Messages
Route::get('/admin/messages/{message}', [AdminMessageController::class, 'show'])
    ->middleware(['auth', 'admin'])
    ->name('admin.messages.show');

require __DIR__.'/auth.php';
