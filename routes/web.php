<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\AdminController;

/*

|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('books.index');
});

/*

|--------------------------------------------------------------------------
| Dashboard (Updated Redirect)
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', function () {
    if (auth()->user()->role === 'admin') {
        return redirect()->route('admin.books');
    }
    return redirect()->route('books.index');
})->middleware(['auth', 'verified'])->name('dashboard');

/*

|--------------------------------------------------------------------------
| User Book Routes
|--------------------------------------------------------------------------
*/

Route::get('/books', [BookController::class, 'index'])->name('books.index');
Route::get('/books/{id}', [BookController::class, 'show'])->name('books.show');

/*

|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [AdminController::class, 'dashboard'])
            ->name('dashboard');

        /*

        |--------------------------
        | Book Management
        |--------------------------
        */

        Route::get('/books', [AdminController::class, 'books'])->name('books');
        Route::get('/books/create', [AdminController::class, 'createBook'])->name('books.create');
        Route::post('/books', [AdminController::class, 'storeBook'])->name('books.store');
        Route::get('/books/{id}/edit', [AdminController::class, 'editBook'])->name('books.edit');
        Route::put('/books/{id}', [AdminController::class, 'updateBook'])->name('books.update');
        Route::delete('/books/{id}', [AdminController::class, 'destroyBook'])->name('books.destroy');

        /*

        |--------------------------
        | Order Management
        |--------------------------
        */

        Route::get('/orders', [AdminController::class, 'orders'])->name('orders');
        Route::get('/orders/{id}', [AdminController::class, 'showOrder'])->name('orders.show');
        Route::put('/orders/{id}', [AdminController::class, 'updateOrder'])->name('orders.update');
        Route::delete('/orders/{id}', [AdminController::class, 'destroyOrder'])->name('orders.destroy');

        /*

        |--------------------------
        | User Management (TAMBAHAN BARU)
        |--------------------------
        */
        Route::get('/users', [AdminController::class, 'users'])->name('users');
        Route::delete('/users/{id}', [AdminController::class, 'destroyUser'])->name('users.destroy');
        Route::patch('/users/{id}/role', [AdminController::class, 'updateUserRole'])->name('users.updateRole');
});

/*

|--------------------------------------------------------------------------
| Authenticated User Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    /*

    |--------------------------
    | Cart
    |--------------------------
    */

    Route::post('/cart/add/{id}', [CartController::class, 'add'])->name('cart.add');
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::delete('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
    Route::patch('/cart/update/{id}', [CartController::class, 'updateQuantity'])->name('cart.update');
    Route::post('/cart/checkout', [CartController::class, 'checkout'])->name('cart.checkout');

    Route::get('/orders', [CartController::class, 'orders'])->name('orders.index');
    Route::get('/orders/{id}', [CartController::class, 'orderDetail'])->name('orders.show');

});

require __DIR__.'/auth.php';
