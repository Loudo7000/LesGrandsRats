@extends('layouts.app')

@section('titre', 'modification de produits')
 
@section('contenu')
  
<div class="container-fluid">
    <div class="row">
        <div class="text-center mb-5">
            <h1>Modification de {{$produitDist->nom}}</h1>
        </div>
    </div>

    <div class="row borT">
        @foreach($couleurs as $couleur)
            <div class="col-xl-2 mt-4">
                
                <div class="card px-1">
                    <div class="box" style="background-color:{{ $couleur->hex}};"></div>
                    <div class="card-body">
                        <h3 class="text-center">{{$couleur->nom}}</h3>
                    </div>
                    @php 
                        $contain = false;
                    @endphp
                    
                    @foreach($produits as $produit)
                        @if( $produit->couleur->nom == $couleur->nom)
                            @php 
                                $contain = true;
                            @endphp
                        @endif
                    @endforeach

                    @if($contain)
                        <a class="btn btn-danger"  href="">Supprimer</a>
                    @else                            
                        <a class="btn btn-primary" href="{{ route('produits.storeCouleurProduit', [$produitDist->nom, $couleur->id]) }}">Ajouter</a>
                    @endif
                </div>
            </div>
        @endforeach
    </div>

@endsection