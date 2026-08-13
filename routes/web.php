<?php

use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\My\PageController as MyPageController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    /*
    |--------------------------------------------------------------------------
    | Профиль
    |--------------------------------------------------------------------------
    */
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    /*
    |--------------------------------------------------------------------------
    | Страницы пользователя
    |--------------------------------------------------------------------------
    */        
    Route::prefix('my')
        ->name('my.')
        ->group(function () {

            Route::resource('pages', MyPageController::class)
                ->except('show');
        });

    /*
    |--------------------------------------------------------------------------
    | Административная зона
    |--------------------------------------------------------------------------
    */        
    Route::middleware('can:admin')
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {

            Route::get('/', function () {
                return redirect()->route('admin.pages.index');
            })->name('index');

            Route::resource('pages', PageController::class)
                ->except('show');

            Route::resource('products', ProductController::class)
                ->except('show');
        });
});

require __DIR__.'/auth.php';