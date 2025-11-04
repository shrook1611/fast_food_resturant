<?php

use Livewire\Volt\Volt;
use Laravel\Fortify\Features;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CartController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\MenuItemController;
use App\Http\Controllers\customer\HomeController;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::view('profile', 'profile')
    ->middleware(['auth','isAdmin'])
    ->name('profile');

Route::get('login', function () {
    if (auth()->check()) {
        return redirect('customer/home');
    }
    return view('livewire.auth.login');
})->name('login');


Route::view('register', 'livewire.auth.register')->name('register');

Route::get('/logout', function () {
    $logout = new \App\Livewire\Actions\Logout();
    $logout();
    return redirect('login');
})->middleware(['auth'])->name('logout');




Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified','isAdmin'])
    ->name('dashboard');



Route::middleware(['auth','isAdmin'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('profile.edit');
    Volt::route('settings/password', 'settings.password')->name('user-password.edit');
    Volt::route('settings/appearance', 'settings.appearance')->name('appearance.edit');

    Volt::route('settings/two-factor', 'settings.two-factor')
        ->middleware(
            when(
                Features::canManageTwoFactorAuthentication()
                    && Features::optionEnabled(Features::twoFactorAuthentication(), 'confirmPassword'),
                ['password.confirm'],
                [],
            ),
        )
        ->name('two-factor.show');

// admin home route
Route::view('/home', 'admin.home')->name('admin.home');
// route for menu category 

Route::get('/menucategory',[MenuController::class,'index'])->name('menucategory.index');
Route::get('/menucategory/create',[MenuController::class,'create'])->name('menucategory.create');
Route::post('/menucategory/store',[MenuController::class,'store'])->name('menucategory.store');
Route::post('/menucategory/update/{id}',[MenuController::class,'update'])->name('menucategory.update');
Route::get('/menucategory/edit/{id}',[MenuController::class,'edit'])->name('menucategory.edit');
Route::get('/menucategory/delete/{id}',[MenuController::class,'delete'])->name('menucategory.delete');
// menu item routes
Route::get('/menuitem',[MenuItemController::class,'index'])->name('menuitem.index');
Route::get('/menuitem/create',[MenuItemController::class,'create'])->name('menuitem.create');
Route::post('/menuitem/store',[MenuItemController::class,'store'])->name('menuitem.store');
Route::get('/menuitem/edit/{id}',[MenuItemController::class,'edit'])->name('menuitem.edit');
Route::post('/menuitem/update/{id}',[MenuItemController::class,'update'])->name('menuitem.update');
Route::get('/menuitem/delete/{id}',[MenuItemController::class,'delete'])->name('menuitem.delete');

// user rotes
Route::get('/users',[UserController::class,'index'])->name('users.index');  
Route::get('/user/create',[UserController::class,'create'])->name('user.create');
Route::post('/user/store',[UserController::class,'store'])->name('user.store');
Route::get('/user/edit/{id}',[UserController::class,'edit'])->name('user.edit');
Route::post('/user/update/{id}',[UserController::class,'update'])->name('user.update');
Route::get('/user/delete/{id}',[UserController::class,'delete'])->name('user.delete');



// admin order routes
Route::get('/admin/orders',[OrderController::class,'index'])->name('admin.orders.index');
Route::post('/admin/orders/{id}',[OrderController::class,'show'])->name('admin.orders.show');
Route::delete('/admin/orders/{id}', [OrderController::class, 'delete'])
    ->name('admin.orders.delete');

// admin booking routes
Route::get('/admin/bookings',[BookingController::class,'index'])->name('admin.bookings.index');
Route::get('/admin/bookings/{id}',[BookingController::class,'show'])->name('admin.bookings.show');

Route::get('/admin/bookings/delete/{id}',[BookingController::class,'delete'])->name('admin.bookings.delete');










});
// customer home route
Route::get('/customer/home',[HomeController::class,'index'])->name('customer.home');
// cart routes
Route::get('/customer/cart',[CartController::class,'index'])->name('customer.cart');
Route::get('/customer/addToCart/{id}',[CartController::class,'addToCart'])->name('customer.addToCart');
Route::get('/customer/deleteItem/{id}',[CartController::class,'deteteItem'])->name('customer.deleteItem');

// order routes

Route::post('/customer/createOrder',[OrderController::class,'createOrder'])->name('customer.createOrder');

    // menu page route
 Route::get('/customer/menu',[HomeController::class,'show'])->name('customer.menu');
//  about page route
 Route::view('/customer/about','customer.about')->name('customer.about');
//  book table route
    Route::view('/customer/booktable','customer.book')->name('customer.booktable');
// booking routes
Route::get('/customer/bookings',[BookingController::class,'index'])->name('customer.bookings');
Route::post('/customer/booktable/store',[BookingController::class,'store'])->name('customer.booktable.store');