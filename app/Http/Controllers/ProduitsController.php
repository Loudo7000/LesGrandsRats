<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Models\Produit;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Session;

class ProduitsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $produits = Produit::all();

        return View('produits.index', compact('produits'));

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
                if($request->has('taille_produit')){
                    //Checkbox checked
                }else{
                    //Checkbox not checked
                }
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
        return View('produits.edit');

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
}
