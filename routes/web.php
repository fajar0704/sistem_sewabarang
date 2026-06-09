<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\OverdueController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TransactionController;
use App\Models\Category;
use App\Models\Item;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    $categories = Category::get();
    $items = Item::take(5)->get();
    return view('user.dashboard', compact(['items', 'categories']));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('admin/dashboard', [HomeController::class, 'index'])->middleware('admin')->name('admin.dashboard');
    Route::get('admin/barang', [ItemController::class, 'index'])->middleware('admin')->name('admin.item');
    Route::get('admin/barang/create', [ItemController::class, 'create'])->middleware('admin')->name('admin.item.create');
    Route::post('admin/barang', [ItemController::class, 'store'])->middleware('admin')->name('admin.item.store');
    Route::get('admin/barang/{item}/edit', [ItemController::class, 'edit'])->middleware('admin')->name('admin.item.edit');
    Route::put('admin/barang/{item}', [ItemController::class, 'update'])->name('admin.item.update')->middleware('admin');
    Route::delete('admin/barang/{item}', [ItemController::class, 'destroy'])->middleware('admin')->name('admin.item.destroy');

    Route::get('admin/kategori', [CategoryController::class, 'index'])->middleware('admin')->name('admin.category');
    Route::get('admin/kategori/create', [CategoryController::class, 'create'])->middleware('admin')->name('admin.category.create');
    Route::post('admin/kategori', [CategoryController::class, 'store'])->middleware('admin')->name('admin.category.store');
    Route::get('admin/kategori/edit/{slug}', [CategoryController::class, 'edit'])->middleware('admin')->name('admin.category.edit');
    Route::put('admin/kategori/{category}', [CategoryController::class, 'update'])->middleware('admin')->name('admin.category.update');
    Route::delete('admin/kategori/{category}', [CategoryController::class, 'destroy'])->middleware('admin')->name('admin.category.destroy');

    Route::get('admin/transaction', [TransactionController::class, 'index'])->middleware('admin')->name('admin.transaction');
    // Route::get('admin/transaction/edit/{transaction}', [TransactionController::class, 'edit'])->middleware('admin')->name('admin.transaction.edit');
    Route::put('admin/transaction/{transaction}', [TransactionController::class, 'update'])->middleware('admin')->name('admin.transaction.update');
    // Route::delete('admin/transaction/{transaction}', [TransactionController::class, 'destroy'])->middleware('admin')->name('admin.transaction.destroy');

    Route::get('/barang', [CustomerController::class, 'item'])->name('user.item');
    Route::get('/barang/detail/{item}', [CustomerController::class, 'detail'])->name('user.item.detail');
    Route::put('/barang/detail/{item}/payment', [CustomerController::class, 'update'])->name('user.item.update');
    Route::get('/barang/{transaction}/{item}', [CustomerController::class, 'success'])->name('user.item.payment.success');
    Route::get('/about', [CustomerController::class, 'about'])->name('user.about');
    Route::get('/contact', [CustomerController::class, 'contact'])->name('user.contact');
    Route::get('/transaction', [CustomerController::class, 'transaction'])->name('user.transaction');

    Route::get('/overdue', [OverdueController::class, 'index'])->name('user.overdue');
    Route::get('/overdue/payment/{overdue}', [OverdueController::class, 'payment'])->name('user.overdue.payment');
    Route::get('/overdue/{overdue}', [OverdueController::class, 'success'])->name('user.overdue.success');


    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
