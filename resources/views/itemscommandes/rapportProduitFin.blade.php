@extends('layouts.app')

@section('titre', 'Rapport Produit Final')
 
@section('contenu')

<div class="container-fluid">
    <div class="row">
<h1 class="text-center my-5">Rapport de produit</h1>

@if (count($itemscommandes)) 

    @if (count($commandeProduits)) 
        @foreach($commandeProduits as $commandeProduit)
            <div class="col-lg-4 mb-3">
                
                <div class="card h-100">
                    <div class="card-body">
                        <h2 class="card-title text-center">{{$commandeProduit->produit}}</h2>
                            @foreach($itemscommandes as $itemscommande)  
                                @if ($commandeProduit->produit == $itemscommande->produit)
                                    <div class="row">
                                            <p class="card-text">{{$itemscommande->user->nom}} / {{$itemscommande->couleur}} / {{$itemscommande->taille}} / x{{$itemscommande->quantite}}  </p>
                                            
                                        
                                    </div>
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