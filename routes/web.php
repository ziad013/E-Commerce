<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminController;


Route::get('/',[HomeController::class,'home']);
Route::get('/dashboard',[HomeController::class,'home_login'])->middleware(['auth', 'verified'])->name('dashboard');
Route::get('/myOrders',[HomeController::class,'myOrders'])->middleware(['auth', 'verified']);

Route::controller(HomeController::class)->group(function(){

    Route::get('stripe', 'stripe');

    Route::post('stripe', 'stripePost')->name('stripe.post');

});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

//Category

    Route::get('admin/dashboard', [HomeController::class, 'index'])->middleware(['auth', 'admin']);
    Route::get('view_category', [AdminController::class, 'view_category'])->middleware(['auth', 'admin']);
    Route::post('add_category', [AdminController::class, 'add_category'])->middleware(['auth', 'admin']);
    Route::get('delete_category/{id}', [AdminController::class, 'delete_category'])->middleware(['auth', 'admin']);
    Route::get('edit_category/{id}', [AdminController::class, 'edit_category'])->middleware(['auth', 'admin']);
    Route::post('update_category/{id}', [AdminController::class, 'update_category'])->middleware(['auth', 'admin']);




//Product

    Route::get('add_product', [AdminController::class, 'add_product'])->middleware(['auth', 'admin']);
    Route::post('upload_product', [AdminController::class, 'upload_product'])->middleware(['auth', 'admin']);
    Route::get('view_product', [AdminController::class, 'view_product'])->middleware(['auth', 'admin']);
    Route::get('delete_product/{id}', [AdminController::class, 'delete_product'])->middleware(['auth', 'admin']);
    Route::get('update_product/{id}', [AdminController::class, 'update_product'])->middleware(['auth', 'admin']);
    Route::post('edit_product/{id}', [AdminController::class, 'edit_product'])->middleware(['auth', 'admin']);
    Route::get('product_search', [AdminController::class, 'product_search'])->middleware(['auth', 'admin']);
    Route::get('product_details/{id}', [HomeController::class, 'product_details'])->middleware(['auth', 'admin']);
    Route::get('add_cart/{id}', [HomeController::class, 'add_cart'])->middleware(['auth', 'verified']);
    Route::get('myCart', [HomeController::class, 'myCart'])->middleware(['auth', 'verified']);
    Route::get('cart_remove/{id}', [HomeController::class, 'cart_remove'])->middleware(['auth', 'verified']);
    Route::post('confirm_order', [HomeController::class, 'confirm_order'])->middleware(['auth', 'verified']);
    Route::get('view_orders', [AdminController::class, 'view_order'])->middleware(['auth', 'admin']);
    Route::get('on_the_way/{id}', [AdminController::class, 'on_the_way'])->middleware(['auth', 'admin']);
    Route::get('delivered/{id}', [AdminController::class, 'delivered'])->middleware(['auth', 'admin']);
    Route::get('print_pdf/{id}', [AdminController::class, 'print_pdf'])->middleware(['auth', 'admin']);
    Route::get('Shop', [HomeController::class, 'Shop']);
Route::get('why', [HomeController::class, 'why']);
Route::get('testimonial', [HomeController::class, 'testimonial']);
Route::get('contact', [HomeController::class, 'contact']);

