<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Session;
use App\Models\Produit;
use App\Models\Couleur;
use App\Models\Campagne;
use App\Http\Requests\ProduitRequest;

class ProduitsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {

        $produits = Produit::where('etat', '=', 'produit')->get();
        $produitDists = Produit::select('nom')->where('etat', '=', 'template')->get();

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
    public function store(ProduitRequest $request)
    {
        try {
                $produit = new Produit($request->all());

                $produitUnique = Produit::where('etat', '=', 'template')->where('nom', '=', $produit->nom)->first();
                if(!(isset($produitUnique)))
                {
                    $produit->etat = 'template';
                    $produit->save();
                }
            }
                
            catch (\Throwable $e) {
                //Gérer l'erreur
                Log::debug($e);
            }
            return redirect()->route('produits.index');
            
    }

    public function storeCouleurProduit($produit, $id)
    {
        $templateProduit = Produit::where('etat', '=', 'template')->where('nom', '=', $produit)->first();

        $data = [
            'nom' => $produit,
            'tailleDispo' => $templateProduit->tailleDispo,
            'couleur_id' => $id,
            ];
            Produit::create($data);
        


            $produits = Produit::where('nom', '=', $produit)->where('etat', '=', 'produit')->get();
            $couleurs = Couleur::where('etat', '=', 'couleur')->get();
            $produitDist = Produit::select('nom')->where('nom', '=', $produit)->where('etat', '=', 'template')->first();
            return View('produits.edit', compact('produits','produitDist','couleurs'));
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

    public function detachCampagneProduitCouleur($idC, $idP)
    {
        try{
            $campagne = Campagne::findOrFail($idC);
            $produit = Produit::findOrFail($idP);
                    $campagne->produits()->detach($produit);
        }
        catch(\Throwable $e){
            Log::debug($e);            
            return redirect()->route('produits.editCampagneProduit',[$produit->nom, $campagne->id])->withErrors(['Relation invalide']); 
        }
        return redirect()->route('produits.editCampagneProduit',[$produit->nom, $campagne->id])->with('message',"Relation créé: " . $campagne->nom . " -> " . $produit->nom);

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
    public function edit($nom)
    {
        $produits = Produit::where('nom', '=', $nom)->where('etat', '=', 'produit')->get();
        $couleurs = Couleur::where('etat', '=', 'couleur')->get();
        $produitDist = Produit::where('nom', '=', $nom)->where('etat', '=', 'template')->first();
        return View('produits.edit', compact('produits','produitDist','couleurs'));
    }

    public function editCampagneProduit($nom ,$id)
    {
        $produits = Produit::where('nom', '=', $nom)->where('etat', '=', 'produit')->get();
        $produitDist = Produit::select('nom')->distinct()->where('nom', '=', $nom)->where('etat', '=', 'template')->first();
        $campagne = Campagne::findOrFail($id);
        return View('produits.editCampagneProduit', compact('produits','produitDist','campagne'));
    }


    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(ProduitRequest $request, $nom)
    {
        
        try {
            $produitTemplate = Produit::where('nom', '=', $nom)->where('etat', '=', 'template')->first();

            if(isset($request->tailleDispo))
            {
                $tailleDispo = $request->tailleDispo;
            }
            else
            {
                $tailleDispo = $produitTemplate->tailleDispo;
            }

            $produits = Produit::where('nom', '=', $nom)->update(['nom' => $request->nom, 'tailleDispo' => $tailleDispo]);
            return redirect()->route('produits.edit', [$request->nom])->with('message', "Modification de " . $request->nom . " réussi!");
        }
        catch (\Throwable $e) {
            Log::debug($e);
            return redirect()->route('produits.edit', [$nom])->withErrors(['la Modification n\'a pas fonctionné']);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($nom, $id)
    {
        try{
            $produit = Produit::where('couleur_id', '=', $id)->where('nom', '=', $nom)->first();

            $produit->delete();
            return redirect()->route('produits.edit' ,[$produit->nom]);
            }
            catch(\Throwable $e){
                Log::debug($e);
                return redirect()->route('produits.index')->withErrors(['La suppression n\'a pas fonctionné']); 
            }
    }

    public function destroyProduit($nom)
    {
        try{
            $produit = Produit::where('nom', '=', $nom)->delete();
            return redirect()->route('produits.edit' ,[$produit->nom]);
            }
            catch(\Throwable $e){
                Log::debug($e);
                return redirect()->route('produits.index')->withErrors(['Vous ne pouvez supprimer un produit présent sur une campagne']); 
            }
    }

    public function detachCampagneProduit($nom, $idC)
    {
        try {
            $campagne = Campagne::findOrFail($idC);
            $produit = Produit::where('nom', '=', $nom)->where('etat', '=', 'produit')->get();
            $campagne->produits()->detach($produit);
        }
        catch(\Throwable $e){
            Log::debug($e);
            return redirect()->route('campagnes.edit',[$idC])->withErrors(['La suppression n\'a pas fonctionné']); 
        }
            return redirect()->route('campagnes.edit',[$idC])->with('message',"La suppression a fonctionné");
    }
}
