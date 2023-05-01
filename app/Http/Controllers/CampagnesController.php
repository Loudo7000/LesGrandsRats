<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Campagne;
use App\Models\Produit;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Session;

class CampagnesController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {

        $campagnes = Campagne::all();

        return View('campagnes.index', compact('campagnes'));

    }

    public function campagneEnCours()
    {

        $campagneEnCours = Campagne::where('etat', '=', 'Périodes de sondage')->first();
        $produits = Produit::all();
        $produitDists = Produit::select('nom')->distinct()->get();

        return View('campagnes.userCampagne', compact('campagneEnCours', 'produits', 'produitDists'));

    }

    public function commande(Request $request)
    {
        try {
            $commande = new Itemcommande($request->all());
            $commande->save();
        }
            
        catch (\Throwable $e) {
            //Gérer l'erreur
            Log::debug($e);
        }
        return redirect()->route('users.profil'); 
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return View('campagnes.create');    
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        try {
            $campagne = new Campagne($request->all());
            $campagne->nom = "Campagnes  " . Carbon::now()->format('Y');
            $campagne->save();
        }
            
        catch (\Throwable $e) {
            //Gérer l'erreur
            Log::debug($e);
        }
        return redirect()->route('campagnes.edit',[$campagne]);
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
        $produitDists = Produit::select('nom')->where('etat', '=', 'template')->get();
        $campagne = Campagne::findOrFail($id);
        return View('campagnes.edit', compact('campagne','produitDists'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
