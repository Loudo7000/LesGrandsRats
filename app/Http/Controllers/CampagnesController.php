<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Campagne;
use App\Models\Produit;
use Carbon\Carbon;
use App\Http\Requests\CampagneRequest;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Session;


    //  États :
    //      Privé
    //      Périodes de sondage
    //      Paiement
    //      Ramassage
    //      Terminées

class CampagnesController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {


        $campagnePublier = Campagne::where('etat', '=', 'Périodes de sondage')->first();
        $campagneEncours = Campagne::where('etat', '!=', 'Privé')->where('etat', '!=', 'Terminées')->first();
        // ->addDays(30)
        $date = Carbon::now()->addDays(30);

        if(isset($campagnePublier))
        {
            if($date >= $campagnePublier->dateFinSondage)
            {
                Session::put('publicCamp', "Paiement");
                $campagnePublier = Campagne::where('id', $campagnePublier->id)->update(['etat' => "Paiement"]);

            }
        }
        else
        {
            $campagnePublier = Campagne::where('etat', '!=', 'Privé')->orderBy('dateDebutSondage','DESC')->first();
            Session::put('publicCamp', $campagnePublier->etat);
        }
        
        $campagnes = Campagne::orderBy('id', 'DESC')->limit(10)->get();

        return View('campagnes.index', compact('campagnes','campagneEncours','date'));

    }


    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
         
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
            $campagne->nom = "Campagne  " . Carbon::now()->format('Y');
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
    public function update(CampagneRequest $request, $id)
    {
        try{
                $campagne = Campagne::findOrFail($id);
                $campagne->nom = $request->nom;
                $campagne->nbmax = $request->nbmax;
                
                $campagne->save();
                return redirect()->route('campagnes.index')->with('message', "Modification de " . $campagne->nom . " réussi!");
            }
            catch(\Throwable $e){
                //Gérer l'erreur
                Log::debug($e);
                return redirect()->route('campagnes.index')->withErrors(['la modification n\'a pas fonctionné']); 
            }
            return redirect()->route('campagnes.index');
            
    }

    public function publication(Request $request, $id)
    {
        try{
            $campagnePublier = Campagne::where('etat', '=', 'Périodes de sondage')->first();

            if(!($campagnePublier))
            {
                $campagne = Campagne::findOrFail($id);
                $campagne->etat = "Périodes de sondage";
                $campagne->dateDebutSondage = Carbon::now();
                $campagne->dateFinSondage = Carbon::now()->addDays(14);
                
                $campagne->save();
                
                Session::put('publicCamp',  $campagne->etat);
                return redirect()->route('campagnes.index')->with('message', "Publication de " . $campagne->nom . " réussi!");
            }
        }
        catch(\Throwable $e){
            //Gérer l'erreur
            Log::debug($e);
            return redirect()->route('campagnes.index')->withErrors(['la publication n\'a pas fonctionné']); 
        }
        return redirect()->route('campagnes.index');
    }

    public function ramassage(Request $request, $id)
    {
        try{
            $campagne = Campagne::findOrFail($id);
            $campagne->etat = "Ramassage";
            Session::put('publicCamp', $campagne->etat);
            
            $campagne->save();
            return redirect()->route('campagnes.index')->with('message', "La campagne " . $campagne->nom . " est en période de ramassage");
        }
        catch(\Throwable $e){
            //Gérer l'erreur
            Log::debug($e);
            return redirect()->route('campagnes.index')->withErrors(['Impossible de changer l\'état de la campagne']); 
        }
        return redirect()->route('campagnes.index');
    }

    public function termineeCampagne(Request $request, $id)
    {
        try{
            $campagne = Campagne::findOrFail($id);
            $campagne->etat = "Terminées";
            Session::put('publicCamp', $campagne->etat);

            $produit = Produit::all();
            $campagne->produits()->detach($produit);
            
            $campagne->save();
            return redirect()->route('campagnes.index')->with('message', "La campagne " . $campagne->nom . " est terminée");
        }
        catch(\Throwable $e){
            //Gérer l'erreur
            Log::debug($e);
            return redirect()->route('campagnes.index')->withErrors(['Impossible de terminée la campagne']); 
        }
        return redirect()->route('campagnes.index');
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
                $campagne = Campagne::findOrFail($id);
        //Si un film a des acteurs, on ne peut pas le supprimer.
                    
                $campagne->delete();
                return redirect()->route('campagnes.index')->with('message', "Suppression de la campagne" . $campagne->nom . " réussi!");
            }
            catch(\Throwable $e){
                //Gérer l'erreur
                Log::debug($e);
                return redirect()->route('campagnes.index')->withErrors(['la suppression n\'a pas fonctionné']); 
                }
                return redirect()->route('campagnes.index');
            
    }
}
