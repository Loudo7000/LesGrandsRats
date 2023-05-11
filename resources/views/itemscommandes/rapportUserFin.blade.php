@extends('layouts.app')

@section('titre', 'Rapport Acheteur')
 
@section('contenu')

<div class="container-fluid">
    <div class="row">
        <h1 class="text-center my-5">Rapport Final d'usager</h1>

            @if (count($itemscommandes)) 

                @if (count($commandeUsers)) 
                
                    @foreach($commandeUsers as $commandeUser)
                        <div class="col-lg-4 mb-3">                
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title text-center">{{$commandeUser->user->nom}}</h4>
                                        @foreach($itemscommandes as $itemscommande)  
                                            @if ($commandeUser->user->nom == $itemscommande->user->nom)
                                                        <p class="card-text">{{$itemscommande->produit}} / {{$itemscommande->couleur}} / {{$itemscommande->taille}} / x{{$itemscommande->quantite}}  </p>
                                                
                                            @endif
                                        @endforeach
                                    
                                </div>
                            </div>

                        </div>
                    @endforeach
                @endif
            @endif    

    </div>
</div>

@endsection