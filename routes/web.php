<?php

use App\Http\Controllers\GiftController;
use App\Http\Controllers\Admin\SettingsController;


Route::get('/', function(){ return redirect('/gift'); });
Route::get('/gift', [GiftController::class, 'index'])->name('gift.index');
Route::post('/gift/pick', [GiftController::class, 'pick'])->name('gift.pick');
Route::get('/gift/products', [GiftController::class, 'products'])->name('gift.products');
Route::post('/gift/send', [GiftController::class, 'sendEmail'])->name('gift.send');


use App\Http\Controllers\AuthController;
// Admin login. We also expose a generic 'login' route name so Laravel's
// auth middleware redirects (which expect route name 'login') work as-is.
Route::get('/admin/login', [AuthController::class, 'showLogin'])->name('admin.login');
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/admin/login', [AuthController::class, 'login'])->name('admin.login.post');
Route::post('/admin/logout', [AuthController::class, 'logout'])->name('admin.logout');

Route::middleware('auth')->group(function(){
	Route::get('/admin/settings/gift', [SettingsController::class, 'edit'])->name('admin.settings.gift');
	Route::post('/admin/settings/gift', [SettingsController::class, 'update'])->name('admin.settings.gift.update');
});

// Admin product list
use App\Http\Controllers\Admin\ProductController;
Route::middleware('auth')->group(function(){
	Route::get('/admin/gifts', [ProductController::class, 'index'])->name('admin.gifts');
	Route::get('/admin/gifts/create', [ProductController::class, 'create'])->name('admin.gifts.create');
	Route::post('/admin/gifts', [ProductController::class, 'store'])->name('admin.gifts.store');
	Route::get('/admin/gifts/{product}/edit', [ProductController::class, 'edit'])->name('admin.gifts.edit');
	Route::put('/admin/gifts/{product}', [ProductController::class, 'update'])->name('admin.gifts.update');
	Route::delete('/admin/gifts/{product}', [ProductController::class, 'destroy'])->name('admin.gifts.destroy');
});