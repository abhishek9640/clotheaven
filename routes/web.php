<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductsController;
use App\Http\Controllers\SubcategoryController;
use App\Http\Controllers\TopcategoryController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WebsiteController;

Route::get('/', [WebsiteController::class, 'home'])->name('home');
Route::get('/about-us', [WebsiteController::class, 'about']);
Route::get('/contact-us', [WebsiteController::class, 'contact']);
Route::get('/terms-and-conditions', [WebsiteController::class, 'terms']);
Route::get('/privacy-policy', [WebsiteController::class, 'privacy']);
Route::get('/return-and-refund', [WebsiteController::class, 'return']);


/*===================================================
                    ADMIN ROUTES
======================================================*/

Route::group(['prefix' => 'admin', 'middleware' => 'auth', 'as' => 'admin.'], function () {
    Route::get('/login', [AdminController::class, 'login'])->name('login');
    Route::post('/login', [AdminController::class, 'login'])->name('loginPost');
    Route::post('/logout', [AdminController::class, 'logout'])->name('logout');

    Route::group(['middleware' => 'checkRole:admin'], function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

        Route::resource('top-categories', TopCategoryController::class);
        Route::resource('categories', CategoryController::class);
        Route::resource('subcategories', SubCategoryController::class);
        Route::resource('products', ProductsController::class);
    });
});
