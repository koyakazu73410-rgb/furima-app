<?php

use App\Http\Controllers\CommentController;
use App\Http\Controllers\AddressController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\MypageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PurchaseController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ItemController::class, 'index'])->name('items.index');
Route::get('/item/{item}', [ItemController::class, 'show'])->name('items.show');

Route::get('/dashboard', function () {
    return redirect()->route('items.index');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/mypage', [MypageController::class, 'index'])
        ->name('mypage.index');
    Route::get('/mypage/profile', [ProfileController::class, 'editMypage'])
        ->name('mypage.profile.edit');
    Route::patch('/mypage/profile', [ProfileController::class, 'updateMypage'])
        ->name('mypage.profile.update');
    Route::get('/sell', [ItemController::class, 'create'])
        ->name('items.create');
    Route::post('/sell', [ItemController::class, 'store'])
        ->name('items.store');

    Route::post('/item/{item}/comment', [CommentController::class, 'store'])
        ->name('comments.store');
    Route::post('/item/{item}/like', [LikeController::class, 'store'])
        ->name('likes.store');
    Route::delete('/item/{item}/like', [LikeController::class, 'destroy'])
        ->name('likes.destroy');
    Route::get('/purchase/{item}', [PurchaseController::class, 'create'])
        ->name('purchases.create');
    Route::post('/purchase/{item}', [PurchaseController::class, 'store'])
        ->name('purchases.store');
    Route::get('/purchase/{item}/success', [PurchaseController::class, 'success'])
        ->name('purchases.success');
    Route::get('/purchase/{item}/cancel', [PurchaseController::class, 'cancel'])
        ->name('purchases.cancel');
    Route::get('/purchase/address/{item}', [AddressController::class, 'edit'])
        ->name('purchases.address.edit');
    Route::patch('/purchase/address/{item}', [AddressController::class, 'update'])
        ->name('purchases.address.update');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
