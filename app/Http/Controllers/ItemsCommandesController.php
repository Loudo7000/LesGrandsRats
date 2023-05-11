<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Campagne;
use App\Models\Produit;
use App\Models\Itemscommande;
use App\Http\Requests\ItemsCommandeRequest;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Session;
use DB;

class ItemsCommandesController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }



    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    public function campagneEnCours()
    {
        try{
            $campagneEnCours = Campagne::where('etat', '=', 'Périodes de sondage')->first();
            Session::put('publicCamp', $campagneEnCours->etat);

            $produits = Produit::where('etat', '=', 'produit')->get();
            $produitDists = Produit::select('nom')->distinct()->get();
            return View('itemscommandes.userCampagne', compact('campagneEnCours', 'produits', 'produitDists'));
        }
        catch (\Throwable $e) {
            //Gérer l'erreur
            Log::debug($e);
            return redirect()->route('users.profil');
        }
    }

    public function rapportUser()
    {
        $campagnePublier = Campagne::where('etat', '!=', 'Privé')->orderBy('dateDebutSondage','DESC')->first();

        if($campagnePublier->etat == "Paiement")
        {
            $itemscommandes = Itemscommande::where('campagne_id', '=', $campagnePublier->id)->get();
            $commandeUsers = Itemscommande::select('user_id')->distinct()->where('campagne_id', '=', $campagnePublier->id)->get();
        }
        else if($campagnePublier->etat == "Ramassage")
        {
            $itemscommandes = Itemscommande::where('campagne_id', '=', $campagnePublier->id)->where('etat', '!=', "Non payé")->get();
            $commandeUsers = Itemscommande::select('user_id')->distinct()->where('campagne_id', '=', $campagnePublier->id)->where('etat', '!=', "Non payé")->get();
        }
        
        return View('itemscommandes.rapportUser', compact('itemscommandes','commandeUsers'));
    }

    public function rapportUserFin($id)
    {
        $campagne = Campagne::findOrFail($id);
        $itemscommandes = Itemscommande::where('campagne_id', '=', $campagne->id)->where('etat', '=', "Ramassé")->get();
        $commandeUsers = Itemscommande::select('user_id')->distinct()->where('campagne_id', '=', $campagne->id)->where('etat', '=', "Ramassé")->get();
        
        return View('itemscommandes.rapportUserFin', compact('itemscommandes','commandeUsers'));
    }

    public function rapportProduit()
    {
        $campagnePublier = Campagne::where('etat', '!=', 'Privé')->orderBy('dateDebutSondage','DESC')->first();

        if($campagnePublier->etat == "Paiement")
        {
            $itemscommandes = Itemscommande::where('campagne_id', '=', $campagnePublier->id)->orderBy('couleur')->orderBy('taille')->get();
            $commandeProduits = Itemscommande::select('produit')->distinct()->where('campagne_id', '=', $campagnePublier->id)->get();
        }
        else if($campagnePublier->etat == "Ramassage")
        {
            $itemscommandes = Itemscommande::where('campagne_id', '=', $campagnePublier->id)->where('etat', '!=', "Non payé")->orderBy('couleur')->orderBy('taille')->get();
            $commandeProduits = Itemscommande::select('produit')->distinct()->where('campagne_id', '=', $campagnePublier->id)->where('etat', '!=', "Non payé")->get();
        }
        

        return View('itemscommandes.rapportProduit', compact('itemscommandes','commandeProduits'));

    }

    public function rapportProduitFin($id)
    {
        $campagne = Campagne::findOrFail($id);
        $itemscommandes = Itemscommande::where('campagne_id', '=', $campagne->id)->where('etat', '=', "Ramassé")->orderBy('couleur')->orderBy('taille')->get();
        $commandeProduits = Itemscommande::select('produit')->distinct()->where('campagne_id', '=', $campagne->id)->where('etat', '=', "Ramassé")->get();
        
        return View('itemscommandes.rapportProduitFin', compact('itemscommandes','commandeProduits'));
    }


    public function commande(ItemsCommandeRequest $request, $nom)
    {
        try {
            $idCampagne = Campagne::where('etat', '=', 'Périodes de sondage')->first();
            $quantite = DB::table('itemscommandes')->where('user_id','=', Session::get('id'))->where('produit','=', $nom)->where('campagne_id','=', $idCampagne->id)->sum('quantite');
            if($request->quantite + $quantite > $idCampagne->nbmax)
            {
                return redirect()->route('itemscommandes.userCampagne')->withErrors(['Vous ne pouvez commander plus que le maximum de cette item']);
            }
            
            if($request->quantite > $idCampagne->nbmax || $request->quantite <= 0)
            {
                return redirect()->route('itemscommandes.userCampagne')->withErrors(['La quantité doit être supérieur à zero']);
            }
            $commande = new Itemscommande($request->all());
            $commande->produit = $nom;
            $commande->campagne_id = $idCampagne->id;
            $commande->user_id = Session::get('id');
            $commande->save();
            return redirect()->route('itemscommandes.userCampagne')->with('message','Ajout réussi!!');
        }
            
        catch (\Throwable $e) {
            //Gérer l'erreur
            Log::debug($e);
            return redirect()->route('itemscommandes.userCampagne');
        }
         
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update($id)
    {
        try {

            $itemscommande = Itemscommande::findOrFail($id);
            
            if($itemscommande->etat == "Non payé")
            $itemscommande->etat = 'Payé';
            else if($itemscommande->etat == "Payé")
            $itemscommande->etat = 'Ramassé';

            $itemscommande->save();
            
            return redirect()->route('itemscommandes.rapportUser')->with('message', "Modification réussi!");
        }
        catch (\Throwable $e) {
            Log::debug($e);
            return redirect()->route('itemscommandes.rapportUser')->withErrors(['la Modification n\'a pas fonctionné']);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        try {
            $itemscommande = Itemscommande::findOrFail($id);
            $itemscommande->delete();
        }
        catch (\Throwable $e) {
            Log::debug($e);
        }
        return redirect()->route('users.profil');
    }
}
