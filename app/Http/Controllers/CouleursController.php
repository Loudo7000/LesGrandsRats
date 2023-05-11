<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Session;
use App\Models\Couleur;
use App\Http\Requests\CouleurRequest;


class CouleursController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $couleurs = Couleur::where('etat', '=', 'couleur')->get();
        return View('couleurs.index', compact('couleurs'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return View('couleurs.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(CouleurRequest $request)
    {
        try {
            $couleur = new Couleur($request->all());
            $couleur->save();
            
            return redirect()->route('couleurs.index')->with('message', "Ajout de " . $couleur->nom . " réussi!");
        }
        catch (\Throwable $e) {
        //Gérer l'erreur
            Log::debug($e);
            return redirect()->route('couleurs.index')->withErrors(["l'ajout n\'a pas fonctionné"]);
        }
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
        try {
            $couleur = Couleur::findOrFail($id);

            $couleur->delete();
            return redirect()->route('couleurs.index')->with('message', "Suppression de " . $couleur->nom . " réussi!");
        }
        catch (\Throwable $e) {
            Log::debug($e);
            return redirect()->route('couleurs.index')->withErrors(['Vous ne pouvez supprimer une couleur présente sur une campagne']);
        }
    }
}
