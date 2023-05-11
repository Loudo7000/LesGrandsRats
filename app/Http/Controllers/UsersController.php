<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Hash;
use App\Http\Requests\UserPasswordRequest;
use App\Http\Requests\UserRequest;
use App\Http\Requests\UserEditRequest;
use Carbon\Carbon;
use App\Models\User;
use App\Models\Itemscommande;
use App\Models\Campagne;
use App\Models\Couleur;
use App\Models\Produit;
use Illuminate\Support\Facades\Auth;

class UsersController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $users = User::where('droit','=', 'admin')->get();
        return View('users.index', compact('users'));
    }

    public function showLoginForm()
    {
        return View('users.showloginform');
    }

    public function profil()
    {
        $campagnePublier = Campagne::where('etat', '!=', 'Privé')->where('etat', '!=', 'Terminées')->orderBy('dateDebutSondage','DESC')->first();

        if(isset($campagnePublier))
        {
            $itemscommandes = Itemscommande::where('user_id', Session::get('id'))->where('campagne_id', '=', $campagnePublier->id)->get();
            $user = User::findOrFail(session('id'));
            return View('users.profil', compact('itemscommandes','user'));
        }
        else
        {
            $user = User::findOrFail(session('id'));
            return View('users.profil', compact('user'));
        }
        
    }

    public function login(Request $request)
    {




        $user = User::where('email', $request->email)->first();
        if(isset($user)){
            Session::put('user', $user);
            Session::put('email', $user->email);
            Session::put('id', $user->id);

        }

        $reussi = Auth::attempt(['email' => $request->email, 'password' => $request->password]);
        
        if($reussi){
            $campagnePublier = Campagne::where('etat', '=', 'Périodes de sondage')->first();
            if(isset($campagnePublier))
            {
                Session::put('publicCamp', $campagnePublier->etat);
                $date = Carbon::now();
                if($date >= $campagnePublier->dateFinSondage)
                {
                    Session::put('publicCamp', "Paiement");
                    $campagnePublier = Campagne::where('id', $campagnePublier->id)->update(['etat' => "Paiement"]);

                }
                if($user->droit == 'client')
                return redirect()->route('itemscommandes.userCampagne')->with('message', "Connexion réussie");
                
            }
            else{
                $campagnePublier = Campagne::where('etat', '!=', 'Privé')->orderBy('dateDebutSondage','DESC')->first();
                Session::put('publicCamp', $campagnePublier->etat);

            }

            return redirect()->route('users.profil')->with('message', "Connexion réussie");
         }
        else{
            return redirect()->route('login')->withErrors(['Informations invalides']); 
        }

    }

    public function logout(Request $request)
    {
        Auth::logout();
    
        $request->session()->invalidate();
    
        $request->session()->regenerateToken();
    
        return redirect('/');
    }

    public function mdpoubli()
    {
        return View('users.MDPOublie');

    }

    public function mdpchange(Request $request)
    {
        $user = User::where('email', $request->email)->first();
        if($user->droit == 'admin')
        {
            return redirect()->route('login')->withErrors(['Accès refuser']);
        }
        if(isset($user)){
        return View('users.editMDP', compact('user'));
        }
        return View('users.MDPOublie')->withErrors(['Informations invalides']);
    }

    public function mdpUpdate(UserPasswordRequest $request, $id)
    {
        try {
            $user = User::findOrFail($id);

            $user->password = Hash::make($request->password);

            $user->save();
            return redirect()->route('users.login');
        }
        catch (\Throwable $e) {
            Log::debug($e);
            return redirect()->route('users.editMDP');
        }

    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return View('users.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(UserRequest $request)
    {
        try{
            $user = new User($request->all());
            $user->password = Hash::make($request->password);
            $user->droit = 'client';
            $user->save();
            if(Session::get('user')->droit == 'su')
            {
                try{
                $user->droit = 'admin';
                $user->password = Hash::make($request->password);
                $user->save();
                return redirect()->route('users.index'); 
                }
                catch (\Throwable $e) {
                    Log::debug($e);
                return redirect()->route('users.create'); 
                }
            }
            
        }
        catch (\Throwable $e) {
            Log::debug($e);
        }

        return redirect()->route('users.login'); 
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(User $user)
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
        $user = User::findOrFail($id);
        if(Session::get('user')->id == $user->id)
        {
            return View('users.edit', compact('user'));
        }
        else
        {
            return redirect()->route('users.profil');
        }
        
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(UserEditRequest $request, $id)
    {
        try{
            $user = User::findOrFail($id);
            $user->nom = $request->nom;
            $user->email = $request->email;

            $user->save();
            return redirect()->route('users.profil')->with('message', 'La modification a fonctionné');
        }
        catch(\Throwable $e){
            Log::debug($e);
            return redirect()->route('users.profil')->withErrors(['La modification n\'a pas fonctionné']); 
        }
        return redirect()->route('users.profil');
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
            $user = User::findOrFail($id);
    //Si un film a des acteurs, on ne peut pas le supprimer.
                
            $user->delete();
            return redirect()->route('users.index')->with('message', "Suppression de l'utilisateur" . $user->nom . " réussi!");
        }
        catch(\Throwable $e){
            //Gérer l'erreur
            Log::debug($e);
            return redirect()->route('users.index')->withErrors(['la suppression n\'a pas fonctionné']); 
            }
            return redirect()->route('users.index');
    }
}
