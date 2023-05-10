<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UsersController;
use App\Http\Controllers\CommandesController;
use App\Http\Controllers\CampagnesController;
use App\Http\Controllers\ItemsCommandesController;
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

        //Connexion
        Route::get('/',
        [UsersController::class, 'showloginform'])->name('login');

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
        [UsersController::class, 'mdpUpdate'])->name('users.mdpUpdate')->middleware('auth');

                //Page Profil
        Route::get('/profil', 
        [UsersController::class, 'profil'])->name('users.profil')->middleware('auth');

        Route::get('/profil/{id}/modifier', 
        [UsersController::class, 'edit'])->name('users.edit')->middleware('auth');
        
        Route::patch('/profil/{id}/modifier', 
        [UsersController::class, 'update'])->name('users.update')->middleware('auth');

        Route::get('/profil/{user}', 
        [UsersController::class, 'show'])->name('users.show')->middleware('auth');

        Route::delete('/profil/{id}/suppression', 
        [UsersController::class, 'destroy'])->name('users.destroy')->middleware('auth');
        
                //Déconnexion
        Route::post('/logout',
        [UsersController::class, 'logout'])->name('users.logout')->middleware('auth');
        
                //afficher
        Route::get('/users/index',
        [UsersController::class, 'index'])->name('users.index')->middleware('auth');

        Route::get('/users/admin',
        [UsersController::class, 'admin'])->name('users.admin')->middleware('auth');
        
                //ajouter
        Route::get('/users/creation',
        [UsersController::class, 'create'])->name('users.create');
                
        Route::post('/users', 
        [UsersController::class, 'store'])->name('users.store');
        
                //modifier
        Route::get('/users/{id}/modifier/', 
        [UsersController::class, 'edit'])->name('users.edit')->middleware('auth');
        
        Route::patch('/users/{id}/modifier/', 
        [UsersController::class, 'update'])->name('users.update')->middleware('auth');
        
                //suprimer
        Route::delete('/users/{id}', 
        [UsersController::class, 'destroy'])->name('users.destroy')->middleware('auth');

        

//produits

                //afficher
        Route::get('/produits/index',
        [produitsController::class, 'index'])->name('produits.index')->middleware('auth');
        
                //ajouter
        Route::get('/produits/creation',
        [produitsController::class, 'create'])->name('produits.create')->middleware('auth');
        
        Route::post('/produits', 
        [produitsController::class, 'store'])->name('produits.store')->middleware('auth');
        
                //modifier
        Route::get('/produits/{nom}/modifier/', 
        [produitsController::class, 'edit'])->name('produits.edit')->middleware('auth');

        Route::patch('/produits/{nom}/modifier/', 
        [produitsController::class, 'update'])->name('produits.update')->middleware('auth');

                //Ajout Campagnes_produit
        Route::get('/produits/{nom}/{id}/editer/', 
        [produitsController::class, 'editCampagneProduit'])->name('produits.editCampagneProduit')->middleware('auth');

        Route::get('/produits/{idC}/{idP}/storeCampagneProduit/', 
        [produitsController::class, 'storeCampagneProduit'])->name('produits.storeCampagneProduit')->middleware('auth');

                //Ajout Couleur_produit
        Route::get('/produits/{produit}/{id}/storeCouleurProduit/', 
        [produitsController::class, 'storeCouleurProduit'])->name('produits.storeCouleurProduit')->middleware('auth');
        
                //suprimer
        Route::delete('/produits/{nom}/{id}/', 
        [produitsController::class, 'destroy'])->name('produits.destroy')->middleware('auth');

        
        Route::get('/detachProduits/{nom}/{idC}', 
        [produitsController::class, 'detachCampagneProduit'])->name('produits.detachCampagneProduit')->middleware('auth');

// ItemsCommandes

                //afficher campagne en cours pour users
        Route::get('/campagnes/enCours',
        [ItemsCommandesController::class, 'campagneEnCours'])->name('itemscommandes.userCampagne');

                //commander
        Route::post('/campagnes/{nom}/enCours', 
        [ItemsCommandesController::class, 'commande'])->name('itemscommandes.commande');

                //suprimer
        Route::delete('/Commandes/{id}/', 
        [ItemsCommandesController::class, 'destroy'])->name('itemscommandes.destroy')->middleware('auth');

                //afficher rapports
        Route::get('/rapport/usager',
        [ItemsCommandesController::class, 'rapportUser'])->name('itemscommandes.rapportUser');

        Route::get('/rapport/usager/final',
        [ItemsCommandesController::class, 'rapportUserFin'])->name('itemscommandes.rapportUserFin');

        Route::get('/rapport/produit',
        [ItemsCommandesController::class, 'rapportProduit'])->name('itemscommandes.rapportProduit');

        Route::get('/rapport/produit/final',
        [ItemsCommandesController::class, 'rapportProduitFin'])->name('itemscommandes.rapportProduitFin');

                //Payé
        Route::patch('/Commandes/{id}/', 
        [ItemsCommandesController::class, 'update'])->name('itemscommandes.update')->middleware('auth');

//campagnes

                //afficher
        Route::get('/campagnes/index',
        [CampagnesController::class, 'index'])->name('campagnes.index')->middleware('auth');
        
                //zoom
        Route::get('/campagnes/{film}', 
        [CampagnesController::class, 'show'])->name('campagnes.show');
        
                //ajouter
        Route::get('/campagnes/creation',
        [CampagnesController::class, 'create'])->name('campagnes.create')->middleware('auth');
        
        Route::post('/campagnes', 
        [CampagnesController::class, 'store'])->name('campagnes.store')->middleware('auth');
        
                //zoom
        Route::get('/campagnes/{film}', 
        [CampagnesController::class, 'show'])->name('campagnes.show')->middleware('auth');
        
                //modifier
        Route::get('/campagnes/{id}/modifier/', 
        [CampagnesController::class, 'edit'])->name('campagnes.edit')->middleware('auth');
        
        Route::patch('/campagnes/{id}/modifier/', 
        [CampagnesController::class, 'update'])->name('campagnes.update')->middleware('auth');

        Route::patch('/campagnes/{id}/publication/', 
        [CampagnesController::class, 'publication'])->name('campagnes.publication')->middleware('auth');
        
        Route::patch('/campagnes/{id}/termineeCampagne/', 
        [CampagnesController::class, 'termineeCampagne'])->name('campagnes.termineeCampagne')->middleware('auth');

        Route::patch('/campagnes/{id}/ramassage/', 
        [CampagnesController::class, 'ramassage'])->name('campagnes.ramassage')->middleware('auth');
        
                //suprimer
        Route::delete('/campagnes/{id}', 
        [CampagnesController::class, 'destroy'])->name('campagnes.destroy')->middleware('auth');

//couleurs

        //afficher
        Route::get('/couleurs/index',
        [couleursController::class, 'index'])->name('couleurs.index')->middleware('auth');
        
                //ajouter
        Route::get('/couleurs/creation',
        [couleursController::class, 'create'])->name('couleurs.create')->middleware('auth');
        
        Route::post('/couleurs', 
        [couleursController::class, 'store'])->name('couleurs.store')->middleware('auth');
        
                //zoom
        Route::get('/couleurs/{film}', 
        [couleursController::class, 'show'])->name('couleurs.show')->middleware('auth');
        
                //modifier
        Route::get('/couleurs/{id}/modifier/', 
        [couleursController::class, 'edit'])->name('couleurs.edit')->middleware('auth');
        
        Route::patch('/couleurs/{id}/modifier/', 
        [couleursController::class, 'update'])->name('couleurs.update')->middleware('auth');
        
                //suprimer
        Route::delete('/couleurs/{id}', 
        [couleursController::class, 'destroy'])->name('couleurs.destroy')->middleware('auth');
        
                //ajouter
        Route::get('/couleurs/creation',
        [couleursController::class, 'create'])->name('couleurs.create')->middleware('auth');

        Route::post('/couleurs', 
        [couleursController::class, 'store'])->name('couleurs.store')->middleware('auth');
        
                //modifier
        Route::get('/couleurs/{id}/modifier/', 
        [couleursController::class, 'edit'])->name('couleurs.edit')->middleware('auth');
        
        Route::patch('/couleurs/{id}/modifier/', 
        [couleursController::class, 'update'])->name('couleurs.update')->middleware('auth');
        
                //suprimer
        Route::delete('/couleurs/{id}', 
        [couleursController::class, 'destroy'])->name('couleurs.destroy')->middleware('auth');


                