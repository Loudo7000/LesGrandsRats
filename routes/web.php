<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UsersController;
use App\Http\Controllers\CommandesController;
use App\Http\Controllers\CampagnesController;
use App\Http\Controllers\ItemCommandesController;
use App\Http\Controllers\ProduitsController;
use App\Http\Controllers\CouleursController;
use Illuminate\Support\Facades\Auth;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

//Users ->middleware('auth')

        //Connexion
        Route::get('/login',
        [UsersController::class, 'showloginform'])->name('login');
        
        Route::post('/login',
        [UsersController::class, 'login'])->name('users.login');
        
                //Déconnexion
        Route::post('/logout',
        [UsersController::class, 'logout'])->name('users.logout');
        
                //afficher
        Route::get('/users/index',
        [UsersController::class, 'index'])->name('users.index');

        Route::get('/users/admin',
        [UsersController::class, 'admin'])->name('users.admin');
        
                //ajouter
        Route::get('/users/creation',
        [UsersController::class, 'create'])->name('users.create');
                
        Route::post('/users', 
        [UsersController::class, 'store'])->name('users.store');
        
                //modifier
        Route::get('/users/{id}/modifier/', 
        [UsersController::class, 'edit'])->name('users.edit');
        
        Route::patch('/users/{id}/modifier/', 
        [UsersController::class, 'update'])->name('users.update');
        
                //suprimer
        Route::delete('/users/{id}', 
        [UsersController::class, 'destroy'])->name('users.destroy');


//produits

        //afficher
        Route::get('/produits/index',
        [produitsController::class, 'index'])->name('produits.index');
        
                //ajouter
        Route::get('/produits/creation',
        [produitsController::class, 'create'])->name('produits.create')->middleware('auth');
        
        Route::post('/produits', 
        [produitsController::class, 'store'])->name('produits.store')->middleware('auth');
        
                //zoom
        Route::get('/produits/{film}', 
        [produitsController::class, 'show'])->name('produits.show');
        
                //modifier
        Route::get('/produits/{id}/modifier/', 
        [produitsController::class, 'edit'])->name('produits.edit')->middleware('auth');
        
        Route::patch('/produits/{id}/modifier/', 
        [produitsController::class, 'update'])->name('produits.update')->middleware('auth');
        
                //suprimer
        Route::delete('/produits/{id}', 
        [produitsController::class, 'destroy'])->name('produits.destroy')->middleware('auth');

//campagnes

        //afficher
        Route::get('/campagnes/index',
        [campagnesController::class, 'index'])->name('campagnes.index');
        
                //ajouter
        Route::get('/campagnes/creation',
        [campagnesController::class, 'create'])->name('campagnes.create')->middleware('auth');
        
        Route::post('/campagnes', 
        [campagnesController::class, 'store'])->name('campagnes.store')->middleware('auth');
        
                //zoom
        Route::get('/campagnes/{film}', 
        [campagnesController::class, 'show'])->name('campagnes.show');
        
                //modifier
        Route::get('/campagnes/{id}/modifier/', 
        [campagnesController::class, 'edit'])->name('campagnes.edit')->middleware('auth');
        
        Route::patch('/campagnes/{id}/modifier/', 
        [campagnesController::class, 'update'])->name('campagnes.update')->middleware('auth');
        
                //suprimer
        Route::delete('/campagnes/{id}', 
        [campagnesController::class, 'destroy'])->name('campagnes.destroy')->middleware('auth');
                
                