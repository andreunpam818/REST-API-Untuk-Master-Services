<?php

use App\Http\Controllers\CustomersController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ServiceController;
use Illuminate\Support\Facades\Route;

Route::get('/', [CustomersController::class, 'index']);

Route::middleware('auth')->group(function () {

    /* customers routes */
    Route::get('/customers', [CustomersController::class, 'index'])
        ->middleware('can:view-customers')
        ->name('customers');
    Route::get('/customers/create', [CustomersController::class, 'create'])
        ->middleware('can:manage-customers')
        ->name('customers.create');

    Route::post('/customers/store', [CustomersController::class, 'store'])
        ->middleware('can:manage-customers')
        ->name('customers.store');

    Route::get('/customers/{id}', [CustomersController::class, 'show'])
        ->middleware('can:view-customers')
        ->name('customers.show');

    Route::get('/customers/{id}/edit', [CustomersController::class, 'edit'])
        ->middleware('can:manage-customers')
        ->name('customers.edit');

    Route::put('/customers/{id}', [CustomersController::class, 'update'])
        ->middleware('can:manage-customers')
        ->name('customers.update');

    Route::delete('/customers/{id}', [CustomersController::class, 'destroy'])
        ->middleware('can:delete-customers')
        ->name('customers.delete');

    /* services routes */
    Route::get('/services', [ServiceController::class, 'index'])
        ->middleware('can:view-services')
        ->name('services.index');

    Route::get('/services/create', [ServiceController::class, 'create'])
        ->middleware('can:manage-services')
        ->name('services.create');

    Route::post('/services', [ServiceController::class, 'store'])
        ->middleware('can:manage-services')
        ->name('services.store');

    Route::get('/services/{service}', [ServiceController::class, 'show'])
        ->middleware('can:view-services')
        ->name('services.show');

    Route::get('/services/{service}/edit', [ServiceController::class, 'edit'])
        ->middleware('can:manage-services')
        ->name('services.edit');

    Route::put('/services/{service}', [ServiceController::class, 'update'])
        ->middleware('can:manage-services')
        ->name('services.update');

    Route::delete('/services/{service}', [ServiceController::class, 'destroy'])
        ->middleware('can:delete-services')
        ->name('services.destroy');

    /* orders routes */
    Route::get('/orders', [OrderController::class, 'index'])
        ->middleware('can:view-orders')
        ->name('orders.index');

    Route::get('/orders/create', [OrderController::class, 'create'])
        ->middleware('can:manage-orders')
        ->name('orders.create');

    Route::post('/orders', [OrderController::class, 'store'])
        ->middleware('can:manage-orders')
        ->name('orders.store');

    Route::get('/orders/{order}', [OrderController::class, 'show'])
        ->middleware('can:view-orders')
        ->name('orders.show');

    Route::get('/orders/{order}/edit', [OrderController::class, 'edit'])
        ->middleware('can:manage-orders')
        ->name('orders.edit');

    Route::put('/orders/{order}', [OrderController::class, 'update'])
        ->middleware('can:manage-orders')
        ->name('orders.update');

    Route::post('/orders/{order}/approve', [OrderController::class, 'approve'])
        ->middleware('can:approve-order,order')
        ->name('orders.approve');

    Route::delete('/orders/{order}', [OrderController::class, 'destroy'])
        ->middleware('can:delete-orders')
        ->name('orders.destroy');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
