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
            @foreach($produits as $produit)
                @if ($produitDist->nom == $produit->nom)  
                    <div class="col-xl-2">
                        <div class="row">
                            <div class="col-xl-4 my-1" style="background-color:{{ $produit->couleur->hex}};">
                                <div class="box "></div>
                            </div>
                            <div class="col-xl-8">
                                <h3 class="">{{$produit->couleur->nom}}</h3>
                            </div>
                            
                        </div>
                    </div>
                @endif
            @endforeach
    </div>
</div>

@endsection