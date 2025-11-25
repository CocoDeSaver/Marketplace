<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminLoginController;
use App\Http\Controllers\Vendor\VendorLoginController;
use App\Http\Controllers\Customer\CustomerLoginController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Customer\CustomerDashboardController;
use App\Http\Controllers\Vendor\VendorDashboardController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\VendorController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Vendor\VendorProductController;
use App\Http\Controllers\Vendor\VendorOrderController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Customer\CustomerProductController;
use App\Http\Controllers\Customer\CheckoutController;
use App\Http\Controllers\Customer\CartController;
use App\Http\Controllers\Customer\FavoriteController;
use App\Http\Controllers\Customer\ReviewController;
use App\Http\Controllers\Customer\CustomerOrderController;
use Illuminate\Http\Request;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function() {
return view('auth.select-login');
})->name('login.select');

Route::post('/set-role', function (Request $request) {
    if (!$request->role) {
        return back()->with('error', 'Pilih salah satu role!');
    }
    session(['login_role' => $request->role]);
    return redirect()->route('login');
})->name('auth.setRole');

Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');


Route::middleware('auth:admin')->prefix('admin')->name('admin.')->group(function (){
Route::get('/dashboard', function(){ return view('dashboard.admin'); })->name('dashboard');
});

Route::middleware('auth:vendor')->prefix('vendor')->name('vendor.')->group(function (){
Route::get('/dashboard', function(){ return view('dashboard.vendor'); })->name('dashboard');
});

Route::middleware('auth:customer')->prefix('customer')->name('customer.')->group(function (){
Route::get('/dashboard', function(){ return view('dashboard.customer'); })->name('dashboard');
});

Route::middleware(['admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard.admin');
});
Route::get('/admin/categories', [CategoryController::class, 'index'])
     ->name('admin.categories.index');
Route::get('/admin/products', [ProductController::class, 'index'])
     ->name('admin.products.index');
Route::get('/admin/vendors', [VendorController::class, 'index'])
     ->name('admin.vendors.index');
Route::get('/admin/orders', [OrderController::class, 'index'])
     ->name('admin.orders.index');
Route::get('/admin/customers', [CustomerController::class, 'index'])
     ->name('admin.customers.index');

Route::middleware('auth:admin')->prefix('admin')->name('admin.')->group(function () {
    Route::resource('categories', \App\Http\Controllers\Admin\CategoryController::class);
});
Route::middleware('auth:admin')->prefix('admin')->name('admin.')->group(function () {
    Route::resource('products', \App\Http\Controllers\Admin\ProductController::class);
});
Route::middleware(['auth:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('customers', \App\Http\Controllers\Admin\CustomerController::class);
});
Route::middleware(['auth:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('vendors', \App\Http\Controllers\Admin\VendorController::class);
});
Route::middleware(['auth:admin'])->prefix('admin')->name('admin.')->group(function(){
    Route::resource('orders', \App\Http\Controllers\Admin\OrderController::class)
        ->except(['create','store']);
});



Route::middleware(['vendor'])->group(function () {
    Route::get('/vendor/dashboard', [VendorDashboardController::class, 'index'])->name('dashboard.vendor');
});

Route::middleware('auth:vendor')->prefix('vendor')->name('vendor.')->group(function () {
    Route::resource('products', \App\Http\Controllers\Vendor\ProductController::class);
});
Route::middleware('auth:vendor')->prefix('vendor')->name('vendor.')->group(function () {
    Route::resource('orders', \App\Http\Controllers\Vendor\OrderController::class);
});
Route::middleware(['auth:vendor'])->group(function () {
    Route::get('/orders', [VendorOrderController::class, 'index'])->name('vendor.orders.index');
    Route::get('/orders/{order}', [VendorOrderController::class, 'show'])->name('vendor.orders.show');
});

Route::middleware(['customer'])->group(function () {
    Route::get('/customer/dashboard', [CustomerDashboardController::class, 'index'])->name('dashboard.customer');
});
    Route::get('/products', [CustomerProductController::class, 'index'])->name('customer.products.index');
    Route::get('/products/{id}', [CustomerProductController::class, 'show'])->name('customer.products.show');

    Route::post('/checkout', [CheckoutController::class, 'process'])->name('checkout.process');

    Route::post('/cart/add/{id}', [CartController::class, 'add'])->name('cart.add');
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/update/{id}', [CartController::class,'update'])->name('cart.update');
    Route::post('/cart/remove/{id}', [CartController::class,'remove'])->name('cart.remove');


    Route::get('/favorite', [FavoriteController::class, 'index'])->name('customer.favorite.index');
    Route::post('/favorite/add/{product}', [FavoriteController::class, 'add'])->name('customer.favorite.add');
    Route::post('/favorite/remove/{product}', [FavoriteController::class, 'remove'])->name('customer.favorite.remove');

    Route::post('/review/{product}', [ReviewController::class, 'store'])
    ->name('customer.review.store');


Route::middleware(['auth:customer'])->group(function () {
    Route::get('/order/{order}/rate', [CustomerOrderController::class, 'rate'])->name('order.rate');
    Route::post('/review/{product}', [ReviewController::class, 'store'])->name('customer.review.store');
});



require __DIR__.'/auth.php';
