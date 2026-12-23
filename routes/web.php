<?php

use App\Http\Controllers\{AuthController as A, ItemController as I, AdminController as D};
use Illuminate\Support\Facades\Route;

Route::get('/', [I::class, 'index'])->name('home');
Route::middleware('guest')->group(function () {
    Route::view('/login', 'auth.login')->name('login');
    Route::view('/register', 'auth.register')->name('register');
    Route::post('/login', [A::class, 'login'])->middleware('throttle:5,1');
    Route::post('/register', [A::class, 'register']);
});
Route::middleware('auth')->group(function () {
    Route::post('/logout', [A::class, 'logout'])->name('logout');
    Route::get('/barangku', [I::class, 'mine'])->name('items.mine');
    Route::patch('/items/{item}/adopted', [I::class, 'adopted'])->name('items.adopted');
    Route::resource('items', I::class)->except(['index', 'show']);
});
Route::get('/items/{item}', [I::class, 'show'])->name('items.show');
Route::get('/items/{item}/photo', [I::class, 'download'])->name('items.download');
Route::middleware(['auth', 'can:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [D::class, 'index'])->name('index');
    Route::post('/categories', [D::class, 'store'])->name('categories.store');
    Route::put('/categories/{category}', [D::class, 'update'])->name('categories.update');
    Route::delete('/categories/{category}', [D::class, 'destroy'])->name('categories.destroy');
    Route::get('/excel', [D::class, 'excel'])->name('excel');
    Route::get('/pdf', [D::class, 'pdf'])->name('pdf');
});
