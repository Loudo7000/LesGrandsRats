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
        [UsersController::class, 'mdpUpdate'])->name('users.mdpUpdate');

                //Page Profil
        Route::get('/profil', 
        [UsersController::class, 'profil'])->name('users.profil')->middleware('auth');
        
                //Déconnexion
        Route::post('/logout',
        [UsersController::class, 'logout'])->name('users.logout')->middleware('auth');
        
                //afficher
        Route::get('/users/index',
        [UsersController::class, 'index'])->name('users.index')->middleware('auth', 'su');
        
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
        [UsersController::class, 'destroy'])->name('users.destroy')->middleware('auth', 'su');

        

//produits

                //afficher
        Route::get('/produits/index',
        [produitsController::class, 'index'])->name('produits.index')->middleware('auth', 'admin');
        
                //ajouter
        Route::get('/produits/creation',
        [produitsController::class, 'create'])->name('produits.create')->middleware('auth', 'admin');
        
        Route::post('/produits', 
        [produitsController::class, 'store'])->name('produits.store')->middleware('auth', 'admin');
        
                //modifier
        Route::get('/produits/{nom}/modifier/', 
        [produitsController::class, 'edit'])->name('produits.edit')->middleware('auth', 'admin');

        Route::patch('/produits/{nom}/modifier/', 
        [produitsController::class, 'update'])->name('produits.update')->middleware('auth', 'admin');

                //Ajout Campagnes_produit
        Route::get('/produits/{nom}/{id}/editer/', 
        [produitsController::class, 'editCampagneProduit'])->name('produits.editCampagneProduit')->middleware('auth', 'admin');

        Route::get('/produits/{idC}/{idP}/storeCampagneProduit/', 
        [produitsController::class, 'storeCampagneProduit'])->name('produits.storeCampagneProduit')->middleware('auth', 'admin');

                //Ajout Couleur_produit
        Route::get('/produits/{produit}/{id}/storeCouleurProduit/', 
        [produitsController::class, 'storeCouleurProduit'])->name('produits.storeCouleurProduit')->middleware('auth', 'admin');
        
                //suprimer
        Route::delete('/produits/{nom}/{id}/', 
        [produitsController::class, 'destroy'])->name('produits.destroy')->middleware('auth', 'admin');

        Route::delete('/produits/{nom}/', 
        [produitsController::class, 'destroyProduit'])->name('produits.destroyProduit')->middleware('auth', 'admin');

        
        Route::get('/detachProduits/{nom}/{idC}', 
        [produitsController::class, 'detachCampagneProduit'])->name('produits.detachCampagneProduit')->middleware('auth', 'admin');

        Route::get('/produits/{idC}/{idP}/detachCampagneProduitCouleur/', 
        [produitsController::class, 'detachCampagneProduitCouleur'])->name('produits.detachCampagneProduitCouleur')->middleware('auth');

// ItemsCommandes

                //afficher campagne en cours pour users
        Route::get('/campagnes/enCours',
        [ItemsCommandesController::class, 'campagneEnCours'])->name('itemscommandes.userCampagne')->middleware('auth');

                //commander
        Route::post('/campagnes/{nom}/enCours', 
        [ItemsCommandesController::class, 'commande'])->name('itemscommandes.commande')->middleware('auth');

                //suprimer
        Route::delete('/Commandes/{id}/', 
        [ItemsCommandesController::class, 'destroy'])->name('itemscommandes.destroy')->middleware('auth');

                //afficher rapports
        Route::get('/rapport/usager',
        [ItemsCommandesController::class, 'rapportUser'])->name('itemscommandes.rapportUser')->middleware('auth', 'admin');

        Route::get('/rapport/usager/final/{id}/',
        [ItemsCommandesController::class, 'rapportUserFin'])->name('itemscommandes.rapportUserFin')->middleware('auth', 'admin');

        Route::get('/rapport/produit',
        [ItemsCommandesController::class, 'rapportProduit'])->name('itemscommandes.rapportProduit')->middleware('auth', 'admin');

        Route::get('/rapport/produit/final{id}/',
        [ItemsCommandesController::class, 'rapportProduitFin'])->name('itemscommandes.rapportProduitFin')->middleware('auth', 'admin');

                //Payé
        Route::patch('/Commandes/{id}/', 
        [ItemsCommandesController::class, 'update'])->name('itemscommandes.update')->middleware('auth', 'admin');

//campagnes

                //afficher
        Route::get('/campagnes/index',
        [CampagnesController::class, 'index'])->name('campagnes.index')->middleware('auth', 'admin');
        
                //ajouter

        Route::get('/campagnes/creation',
        [CampagnesController::class, 'create'])->name('campagnes.create')->middleware('auth', 'admin');
        

        Route::post('/campagnes', 
        [CampagnesController::class, 'store'])->name('campagnes.store')->middleware('auth', 'admin');
        
                //modifier
        Route::get('/campagnes/{id}/modifier/', 
        [CampagnesController::class, 'edit'])->name('campagnes.edit')->middleware('auth', 'admin');
        
        Route::patch('/campagnes/{id}/modifier/', 
        [CampagnesController::class, 'update'])->name('campagnes.update')->middleware('auth', 'admin');

        Route::patch('/campagnes/{id}/publication/', 
        [CampagnesController::class, 'publication'])->name('campagnes.publication')->middleware('auth', 'admin');
        
        Route::patch('/campagnes/{id}/termineeCampagne/', 
        [CampagnesController::class, 'termineeCampagne'])->name('campagnes.termineeCampagne')->middleware('auth', 'admin');

        Route::patch('/campagnes/{id}/ramassage/', 
        [CampagnesController::class, 'ramassage'])->name('campagnes.ramassage')->middleware('auth', 'admin');
        
                //suprimer
        Route::delete('/campagnes/{id}', 
        [CampagnesController::class, 'destroy'])->name('campagnes.destroy')->middleware('auth', 'admin');

//couleurs

        //afficher
        Route::get('/couleurs/index',
        [couleursController::class, 'index'])->name('couleurs.index')->middleware('auth', 'admin');
        
                //ajouter
        Route::get('/couleurs/creation',
        [couleursController::class, 'create'])->name('couleurs.create')->middleware('auth', 'admin');
        
        Route::post('/couleurs', 
        [couleursController::class, 'store'])->name('couleurs.store')->middleware('auth', 'admin');
        
                //suprimer
        Route::delete('/couleurs/{id}', 
        [couleursController::class, 'destroy'])->name('couleurs.destroy')->middleware('auth', 'admin');


                