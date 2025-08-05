<?php

use App\Livewire\Customer\Carts;
use App\Livewire\Customer\Explore;
use App\Livewire\Customer\Home;
use App\Livewire\Customer\Product;
use App\Livewire\Customer\Profile;
use App\Livewire\Customer\Search;
use App\Livewire\Customer\Transactions;
use App\Livewire\Customer\Wishlists;
use App\Livewire\Welcome;
use Illuminate\Support\Facades\Route;

Route::get('/', Welcome::class)->middleware('guest:customer')->name('login');

Route::middleware('auth:customer')->group(function() {
    Route::get('/home', Home::class)->name('home');
    Route::get('/explore', Explore::class)->name('explore');
    Route::get('/explore/{id}', Product::class)->name('product');
    Route::get('/search', Search::class)->name('search');

    Route::get('/profile', Profile::class)->name('profile');
    Route::get('/carts', Carts::class)->name('carts');
    Route::get('/wishlists', Wishlists::class)->name('wishlists');
    Route::get('/transactions', Transactions::class)->name('transactions');
});