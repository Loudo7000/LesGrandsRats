<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Session;
use App\Models\Film;
use App\Models\Acteur;
use App\Http\Requests\FilmRequest;


class FilmsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $films = Film::orderBy('titre', 'asc')->get();
        return View('films.index', compact('films'));
    }

        /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function Ratflix()
    {
        $films = Film::limit(12)->orderBy('titre', 'asc')->get();
        $filmsHeros = Film::where('categorie', 'hero')->limit(6)->get();
        $filmsAnimes = Film::where('categorie', 'anime')->limit(6)->get();
        return View('films.ratflix', compact('films','filmsHeros','filmsAnimes'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $afiches = Film::distinct()->get('categorie');
        return View('films.create',  compact('afiches'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(FilmRequest $request)
    {
        try {
            $film = new Film($request->all());

            $uploadedFile = $request->file('url');
            $nomFichierUnique = str_replace(' ', '_', $film->titre) . '-' . uniqid() . '.' . $uploadedFile->extension(); 

            try {
            $request->url->move(public_path('img/films'), $nomFichierUnique);
            }
            catch(\Symfony\Component\HttpFoundation\File\Exception\FileException $e) {
                Log::debug($e);
                Log::error("Erreur lors du téléversement du fichier. ", [$e]);
            }

            $film->url = $nomFichierUnique;
            $film->save();
            
            return redirect()->route('films.index')->with('message', "Ajout de " . $film->titre . " réussi!");
        }
        catch (\Throwable $e) {
        //Gérer l'erreur
            Log::debug($e);
            return redirect()->route('films.index')->withErrors(["l'ajout n\'a pas fonctionné"]);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Film $film)
    {
        return View('films.show', compact('film'));

    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $film = Film::findOrFail($id);
        $afiches = Film::distinct()->get('categorie');
        return View('films.edit', compact('film', 'afiches'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(FilmRequest $request, $id)
    {
        try {
            $film = Film::findOrFail($id);

            $film->titre = $request->titre;
            $film->genre = $request->genre;
            $film->duree = $request->duree;
            $film->resume = $request->resume;

        
            $image_path = public_path('img/films').'/'.$film->url; unlink($image_path);
            
            if(File::exists($image_path)) {
                File::delete($image_path);
            }

            $uploadedFile = $request->file('url');
            $nomFichierUnique = str_replace(' ', '_', $film->titre) . '-' . uniqid() . '.' . $uploadedFile->extension(); 

            try {
            $request->url->move(public_path('img/films'), $nomFichierUnique);
            }
            catch(\Symfony\Component\HttpFoundation\File\Exception\FileException $e) {
                Log::debug($e);
                Log::error("Erreur lors du téléversement du fichier. ", [$e]);
            }

            $film->url = $nomFichierUnique;
            $film->categorie = $request->categorie;
            $film->dateSortie = $request->dateSortie;
            $film->trailer = $request->trailer;

            $film->save();
            return redirect()->route('films.index')->with('message', "Modification de " . $film->titre . " réussi!");
        }
        catch (\Throwable $e) {
            Log::debug($e);
            return redirect()->route('films.index')->withErrors(['la Modification n\'a pas fonctionné']);
        }
        return redirect()->route('films.index');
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
            $film = Film::findOrFail($id);

            $film->acteurs()->detach();
            $image_path = public_path('img/films').'/'.$film->url; unlink($image_path);
            
            if(File::exists($image_path)) {
                File::delete($image_path);
            }
            
            $film->delete();
            return redirect()->route('films.index')->with('message', "Suppression de " . $film->titre . " réussi!");
        }
        catch (\Throwable $e) {
            Log::debug($e);
            return redirect()->route('films.index')->withErrors(['la suppression n\'a pas fonctionné']);
        }
        return redirect()->route('films.index');
    }

    public function detachFilmActeur($idf, $ida)
    {
        try{
            $film = Film::findOrFail($idf);
            $acteur = Acteur::findOrFail($ida);
            
        /*Verifier sur la relation existe*/ 
            if($film->acteurs->contains($acteur)){
                    $film->acteurs()->detach($acteur);
                }
                $film->save();
    
                return redirect()->route('films.index')->with('message',"Relation supprimer: " . $film->titre . " -> " . $acteur->prenom . " " . $acteur->nom );
        }
        catch(\Throwable $e){
            Log::debug($e);
            return redirect()->route('films.index')->withErrors(['Suppression de relation invalide']); 
        }
            
    }
}
