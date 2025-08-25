<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RestaurantController;
use App\Http\Controllers\DeliveryZoneController;
use App\Http\Controllers\DeliveryManController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\OrderAssignmentController;

Route::view('/', 'layouts.app');

// RestaurantController Route
Route::get('/restaurants', [RestaurantController::class, 'index'])->name('restaurants.index');
Route::get('/restaurants/create', [RestaurantController::class, 'create'])->name('restaurants.create');
Route::post('/restaurants', [RestaurantController::class, 'store'])->name('restaurants.store');
Route::get('/restaurants/{restaurant}/edit', [RestaurantController::class, 'edit'])->name('restaurants.edit');
Route::put('/restaurants/{restaurant}', [RestaurantController::class, 'update'])->name('restaurants.update');
Route::delete('/restaurants/{restaurant}', [RestaurantController::class, 'destroy'])->name('restaurants.destroy');

// DeliveryZoneController Route
Route::get('/delivery-zones', [DeliveryZoneController::class, 'index'])->name('delivery_zones.index');
Route::get('/delivery-zones/create', [DeliveryZoneController::class, 'create'])->name('delivery_zones.create');
Route::post('/delivery-zones', [DeliveryZoneController::class, 'store'])->name('delivery_zones.store');
Route::get('/delivery-zones/{deliveryZone}/edit', [DeliveryZoneController::class, 'edit'])->name('delivery_zones.edit');
Route::put('/delivery-zones/{deliveryZone}', [DeliveryZoneController::class, 'update'])->name('delivery_zones.update');
Route::delete('/delivery-zones/{deliveryZone}', [DeliveryZoneController::class, 'destroy'])->name('delivery_zones.destroy');

// DeliveryManController Route
Route::get('/delivery-men', [DeliveryManController::class, 'index'])->name('delivery_men.index');
Route::get('/delivery-men/create', [DeliveryManController::class, 'create'])->name('delivery_men.create');
Route::post('/delivery-men', [DeliveryManController::class, 'store'])->name('delivery_men.store');
Route::get('/delivery-men/{deliveryMan}/edit', [DeliveryManController::class, 'edit'])->name('delivery_men.edit');
Route::put('/delivery-men/{deliveryMan}', [DeliveryManController::class, 'update'])->name('delivery_men.update');
Route::delete('/delivery-men/{deliveryMan}', [DeliveryManController::class, 'destroy'])->name('delivery_men.destroy');

// OrderController Route
Route::resource('orders', OrderController::class);

// OrderAssignmentController Route
Route::resource('order_assignments', OrderAssignmentController::class);