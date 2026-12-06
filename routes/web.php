<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\WebsiteController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ReservationController;
// ───────────── Site public ─────────────
Route::get('/', [WebsiteController::class, 'index'])->name('website.index');
Route::get('/restaurants', [WebsiteController::class, 'restaurants'])->name('website.restaurants');
Route::get('/restaurants/{id}', [WebsiteController::class, 'restaurant'])->whereNumber('id')->name('website.restaurant');
Route::middleware('auth')->group(function () {

    Route::get('/reservation/{restaurant?}', [ReservationController::class, 'create'])
    ->whereNumber('restaurant')
    ->name('website.reservation');
    Route::post('/reservation', [ReservationController::class, 'store'])
        ->name('website.reservation.store');

    Route::get('/my-reservations', [ReservationController::class, 'index'])
    ->name('website.reservations');

    Route::patch('/my-reservations/{reservation}/cancel', [ReservationController::class, 'cancel'])
        ->name('website.reservation.cancel');

});

Route::get('/login', [WebsiteController::class, 'login'])->name('website.login');
Route::get('/register', [WebsiteController::class, 'register'])->name('website.register');
Route::post('/login', [AuthController::class, 'login'])->name('website.login.submit');
Route::post('/register', [AuthController::class, 'register'])->name('website.register.submit');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('website.logout');
// Le lien « Menu » de la navbar pointe vers la liste des restaurants (ancre #menu de la page d'accueil).

// ───────────── Back-office ─────────────
// TODO backend : ajouter le middleware ['auth', 'admin'] et les routes POST/PUT/DELETE.
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function ()  {
    Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');
    Route::get('restaurants', [Admin\RestaurantController::class, 'index'])->name('restaurants.index');
    Route::get('restaurants/create', [Admin\RestaurantController::class, 'create'])->name('restaurants.create');
    Route::get('restaurants/{id}/edit', [Admin\RestaurantController::class, 'edit'])->name('restaurants.edit');
    Route::get('tables', [Admin\TableController::class, 'index'])->name('tables.index');
    Route::get('meals', [Admin\MealController::class, 'index'])->name('meals.index');
    Route::get('meals/create', [Admin\MealController::class, 'create'])->name('meals.create');
    Route::get('meals/{id}/edit', [Admin\MealController::class, 'edit'])->name('meals.edit');
    Route::get('reservations', [Admin\ReservationController::class, 'index'])->name('reservations.index');
    Route::get('reservations/{reservation}', [Admin\ReservationController::class, 'show'])->name('reservations.show');
    Route::patch('reservations/{reservation}/status', [Admin\ReservationController::class, 'updateStatus'])->name('reservations.status');
    Route::get('customers', [Admin\CustomerController::class, 'index'])->name('customers.index');
    Route::get('customers/{customer}', [Admin\CustomerController::class, 'show'])->name('customers.show');
    Route::patch('customers/{customer}/toggle', [Admin\CustomerController::class, 'toggle'])->name('customers.toggle');
    Route::get('profile', [Admin\ProfileController::class, 'edit'])->name('profile');
});
