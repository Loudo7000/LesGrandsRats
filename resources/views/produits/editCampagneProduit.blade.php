@extends('layouts.app')

@section('titre', 'modification de produits')
 
@section('contenu')
  
<div class="container-fluid">
    <div class="row">
        <div class="text-center mb-5">
            <h1>Édition de {{$produitDist->nom}}</h1>
        </div>
    </div>

    <a class="btn btn-info mb-3" href="{{ route('campagnes.edit', [$campagne->id]) }}"> Retour </a>
    
    <div class="row borT">
        @foreach($produits as $produit)
            @if ($produitDist->nom == $produit->nom)  
                <div class="col-lg-2 col-md-6 mt-4">
                    <div class="card px-1">
                        <div class="box" style="background-color:{{ $produit->couleur->hex}};"></div>
                        <div class="card-body">
                            <h3 class="text-center">{{$produit->couleur->nom}}</h3>
                        </div>
                            
                        @php 
                            $contain = false;
                        @endphp
                        
                        @foreach($campagne->produits->where('nom', $produitDist->nom) as $campageProduit)

                            @if( $produit->couleur->nom == $campageProduit->couleur->nom)
                                @php 
                                    $contain = true;
                                @endphp
                            @endif

                        @endforeach

                        @if($contain)
                            <a class="btn btn-danger"href="{{ route('produits.detachCampagneProduitCouleur', [$campagne->id , $produit->id]) }}">Supprimer</a>
                        @else
                            <a class="btn btn-primary" href="{{ route('produits.storeCampagneProduit', [$campagne->id , $produit->id]) }}">Ajouter</a>
                        @endif
                    </div>
                </div>
            @endif
        @endforeach
    </div>



</div>

@endsection