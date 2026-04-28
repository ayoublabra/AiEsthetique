<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategorieController;
use App\Http\Controllers\ShopController;

use App\Http\Controllers\PrestationController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\HomeController;


Route::get('/', [HomeController::class, 'index']);
Route::get('/categories/{id?}', [HomeController::class, 'categoriesPage'])->name('categories');
Route::get('/categories/{nom?}/shops', [HomeController::class, 'shopsPage'])->name('shops');
Route::get('/categories/{nom?}/shops/{nom_shop?}', [HomeController::class, 'detailShop'])->name('detailShop');


// ADMIN
// Route::middleware(['auth', 'role:Admin'])
//     ->prefix('admin')
//     ->name('admin.')
//     ->group(function () {

//     Route::get('/dashboard', function () {
//         return view('admin.dashboard');
//     })->name('dashboard');

//     Route::resource('categories', CategorieController::class);
//     Route::get('getSousCategorie', [CategorieController::class, 'getSousCategorie']);
//     Route::resource('shops', ShopController::class);
//     Route::resource('prestations', PrestationController::class);
//     Route::resource('users', UserController::class);
//     Route::resource('menus', MenuController::class);
// });

// CLIENT
// Route::middleware(['auth', 'role:Client'])->group(function () {
//     Route::get('/client/dashboard', function () {
//         return "Client Dashboard";
//     });
// });

// // PARTICULIER
// Route::middleware(['auth', 'role:Particulier'])
//     ->prefix('particulier')
//     ->name('particulier.')
//     ->group(function () {

//     Route::get('/dashboard', function () {
//         return view('particulier.dashboard');
//     })->name('dashboard');

//     Route::get('getSousCategorie', [CategorieController::class, 'getSousCategorie']);
//     Route::resource('shops', ParticulierShopController::class);
//     Route::resource('profile', ProfileController::class);
//     Route::resource('prestations', PrestationController::class);
//     Route::resource('menus', MenuController::class);
// });
Route::middleware(['auth', 'isAdmin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');
    Route::get('/calendar', function () {
        return view('admin.calendar');
    });
    Route::resource('categories', CategorieController::class);
    Route::get('getSousCategorie', [CategorieController::class, 'getSousCategorie']);
    Route::resource('shops', ShopController::class);
    Route::resource('prestations', PrestationController::class);
    Route::resource('users', UserController::class);
    Route::resource('menus', MenuController::class);
});
Route::middleware(['auth', 'isParticulier'])
    ->prefix('particulier')
    ->name('particulier.')
    ->group(function () {

    Route::get('/dashboard', function () {
        return view('particulier.dashboard');
    })->name('dashboard');

    Route::resource('categories', CategorieController::class);
    Route::get('getSousCategorie', [CategorieController::class, 'getSousCategorie']);
    Route::resource('shops', ShopController::class);
    Route::resource('prestations', PrestationController::class);
    Route::resource('menus', MenuController::class);
});


// Route::middleware('auth')->group(function () {
//     Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
//     Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
//     Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
// });

require __DIR__.'/auth.php';
