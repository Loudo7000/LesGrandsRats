<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Session;
use App\Models\Produit;
use App\Models\Couleur;
use App\Models\Campagne;

class ProduitsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $produits = Produit::orderBy('nom', 'asc')->get();
        $produitDists = Produit::select('nom')->distinct()->orderBy('nom', 'asc')->get();

        return View('produits.index', compact('produits','produitDists'));

    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return View('produits.create');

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
                $produit = new Produit($request->all());
                $produit->save();
            }
                
            catch (\Throwable $e) {
                //Gérer l'erreur
                Log::debug($e);
            }
            return redirect()->route('produits.index');
            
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

        $produits = Produit::where('nom', '=', $id)->get();
        $produitDist = Produit::select('nom')->distinct()->where('nom', '=', $id)->first();
        return View('produits.edit', compact('produits','produitDist'));

    }

    public function editCampagneProduit($nom ,$id)
    {

        $produits = Produit::where('nom', '=', $nom)->get();
        $produitDist = Produit::select('nom')->distinct()->where('nom', '=', $nom)->first();
        $campagne = Campagne::findOrFail($id);
        return View('produits.editCampagneProduit', compact('produits','produitDist','campagne'));

    }

    public function storeCampagneProduit($idC, $idP)
    {
        try{
            $campagne = Campagne::findOrFail($idC);
            $produit = Produit::findOrFail($idP);
            
        /*Verifier sur la relation existe*/ 
            if($campagne->produits->contains($produit)){                
                return redirect()->route('produits.editCampagneProduit',[$produit->nom, $campagne->id])->withErrors(['Relation existe!']);

                }
                else{
                    $campagne->produits()->attach($produit);
                }
                $campagne->save();
        }
        catch(\Throwable $e){
            Log::debug($e);            
            return redirect()->route('produits.editCampagneProduit',[$produit->nom, $campagne->id])->withErrors(['Relation invalide']); 
        }
        return redirect()->route('produits.editCampagneProduit',[$produit->nom, $campagne->id])->with('message',"Relation créé: " . $campagne->nom . " -> " . $produit->nom);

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
        try{
            $produit = Produit::findOrFail($id);

            $produit->delete();
            return redirect()->route('produits.index')->with('message', "Suppression du produit " . $produit->nom_produit  . " réussi!");
            }
            catch(\Throwable $e){
                Log::debug($e);
                return redirect()->route('produits.index')->withErrors(['La suppression n\'a pas fonctionné']); 
            }
                return redirect()->route('produits.index');
    }

    public function detachCampagneProduit($nom, $idC)
    {
        try {
            $campagne = Campagne::findOrFail($idC);
            $produit = Produit::where('nom', '=', $nom)->get();
            $campagne->produits()->detach($produit);
        }
        catch(\Throwable $e){
            Log::debug($e);
            return redirect()->route('campagnes.edit',[$idC])->withErrors(['La suppression n\'a pas fonctionné']); 
        }
            return redirect()->route('campagnes.edit',[$idC])->with('message',"La suppression a fonctionné");
    }
}
