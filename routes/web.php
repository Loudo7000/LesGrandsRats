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

//Users ->middleware('auth');

        //Connexion
        Route::get('/login',
        [UsersController::class, 'showloginform'])->name('login');
        
        Route::post('/login',
        [UsersController::class, 'login'])->name('users.login');

                //oublier Mot de passe 
        Route::get('/mdp/oublie',
        [UsersController::class, 'mdpoubli'])->name('users.mdpoubli');
                
                //changement mot de passe 
        Route::post('/mdp/modification',
        [UsersController::class, 'mdpchange'])->name('users.mdpchange');

        Route::patch('/mdp/{id}/modification', 
        [UsersController::class, 'mdpUpdate'])->name('users.mdpUpdate');

                //Page Profil
        Route::get('/profil', 
        [UsersController::class, 'profil'])->name('users.profil');
        
                //Déconnexion
        Route::post('/logout',
        [UsersController::class, 'logout'])->name('users.logout');
        
                //afficher
        Route::get('/users/index',
        [UsersController::class, 'index'])->name('users.index');

        Route::get('/users/admin',
        [UsersController::class, 'admin'])->name('users.admin')->middleware('auth');
        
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
        [produitsController::class, 'create'])->name('produits.create');
        
        Route::post('/produits', 
        [produitsController::class, 'store'])->name('produits.store');
        
                //zoom
        Route::get('/produits/{film}', 
        [produitsController::class, 'show'])->name('produits.show');
        
                //modifier
        Route::get('/produits/{id}/modifier/', 
        [produitsController::class, 'edit'])->name('produits.edit');
        
        Route::patch('/produits/{id}/modifier/', 
        [produitsController::class, 'update'])->name('produits.update');
        
                //suprimer
        Route::delete('/produits/{id}', 
        [produitsController::class, 'destroy'])->name('produits.destroy');

//campagnes

        //afficher
        Route::get('/campagnes/index',
        [CampagnesController::class, 'index'])->name('campagnes.index');
        
                //ajouter
        Route::get('/campagnes/creation',
        [CampagnesController::class, 'create'])->name('campagnes.create');
        
        Route::post('/campagnes', 
        [CampagnesController::class, 'store'])->name('campagnes.store');
        
                //zoom
        Route::get('/campagnes/{film}', 
        [CampagnesController::class, 'show'])->name('campagnes.show');
        
                //modifier
        Route::get('/campagnes/{id}/modifier/', 
        [CampagnesController::class, 'edit'])->name('campagnes.edit');
        
        Route::patch('/campagnes/{id}/modifier/', 
        [CampagnesController::class, 'update'])->name('campagnes.update');
        
                //suprimer
        Route::delete('/campagnes/{id}', 
        [CampagnesController::class, 'destroy'])->name('campagnes.destroy');
                

//couleurs

        //afficher
        Route::get('/couleurs/index',
        [couleursController::class, 'index'])->name('couleurs.index');
        
                //ajouter
        Route::get('/couleurs/creation',
        [couleursController::class, 'create'])->name('couleurs.create');
        
        Route::post('/couleurs', 
        [couleursController::class, 'store'])->name('couleurs.store');
        
                //zoom
        Route::get('/couleurs/{film}', 
        [couleursController::class, 'show'])->name('couleurs.show');
        
                //modifier
        Route::get('/couleurs/{id}/modifier/', 
        [couleursController::class, 'edit'])->name('couleurs.edit');
        
        Route::patch('/couleurs/{id}/modifier/', 
        [couleursController::class, 'update'])->name('couleurs.update');
        
                //suprimer
        Route::delete('/couleurs/{id}', 
        [couleursController::class, 'destroy'])->name('couleurs.destroy');
                