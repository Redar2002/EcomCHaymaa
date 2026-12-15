<?php

use App\Http\Controllers\Account\AccountController;
use App\Http\Controllers\Account\OrderController as AccountOrderController;
use App\Http\Controllers\Admin;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\TrackingController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Boutique
|--------------------------------------------------------------------------
*/
Route::get('/', HomeController::class)->name('home');
Route::get('/boutique', [ShopController::class, 'index'])->name('shop.index');
Route::get('/produit/{product:slug}', [ProductController::class, 'show'])->name('products.show');

Route::prefix('panier')->name('cart.')->controller(CartController::class)->group(function () {
    Route::get('/', 'index')->name('index');
    Route::post('/ajouter', 'store')->middleware('throttle:cart')->name('store');
    Route::patch('/{key}', 'update')->middleware('throttle:cart')->name('update');
    Route::delete('/{key}', 'destroy')->name('destroy');
    Route::delete('/', 'clear')->name('clear');
});

Route::prefix('commande')->name('checkout.')->controller(CheckoutController::class)->group(function () {
    Route::get('/', 'create')->name('create');
    Route::post('/', 'store')->middleware('throttle:checkout')->name('store');
    Route::get('/confirmation/{order:number}', 'success')->name('success');
});

Route::prefix('suivi-commande')->name('tracking.')->controller(TrackingController::class)->group(function () {
    Route::get('/', 'index')->name('index');
    Route::post('/', 'lookup')->middleware('throttle:tracking')->name('lookup');
    Route::get('/{order:number}', 'show')->middleware('signed')->name('show');
});

Route::post('/newsletter', [NewsletterController::class, 'store'])->middleware('throttle:newsletter')->name('newsletter.store');

Route::get('/contact', [ContactController::class, 'create'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->middleware('throttle:contact')->name('contact.store');

Route::controller(PageController::class)->group(function () {
    Route::get('/a-propos', 'about')->name('pages.about');
    Route::get('/faq', 'faq')->name('pages.faq');
    Route::get('/cgv', 'terms')->name('pages.terms');
});

/*
|--------------------------------------------------------------------------
| Espace client
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->prefix('mon-compte')->group(function () {
    Route::get('/', [AccountController::class, 'dashboard'])->name('dashboard');
    Route::get('/commandes', [AccountOrderController::class, 'index'])->name('account.orders.index');
    Route::get('/commandes/{order:number}', [AccountOrderController::class, 'show'])->name('account.orders.show');

    Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profil', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profil', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| Administration
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', Admin\DashboardController::class)->name('dashboard');

    Route::resource('produits', Admin\ProductController::class)
        ->except('show')
        ->parameters(['produits' => 'product'])
        ->names('products');
    Route::delete('produits/{product}/images/{image}', [Admin\ProductController::class, 'destroyImage'])
        ->scopeBindings()
        ->name('products.images.destroy');

    Route::resource('categories', Admin\CategoryController::class)->except('show');

    Route::get('commandes', [Admin\OrderController::class, 'index'])->name('orders.index');
    Route::get('commandes/{order}', [Admin\OrderController::class, 'show'])->name('orders.show');
    Route::patch('commandes/{order}/statut', [Admin\OrderController::class, 'updateStatus'])->name('orders.status');
    Route::post('commandes/{order}/renvoyer-confirmation', [Admin\OrderController::class, 'resendConfirmation'])
        ->middleware('throttle:10,1')
        ->name('orders.resend');

    Route::get('clients', [Admin\CustomerController::class, 'index'])->name('customers.index');

    Route::get('messages', [Admin\MessageController::class, 'index'])->name('messages.index');
    Route::get('messages/{message}', [Admin\MessageController::class, 'show'])->name('messages.show');
    Route::delete('messages/{message}', [Admin\MessageController::class, 'destroy'])->name('messages.destroy');
});

require __DIR__.'/auth.php';
