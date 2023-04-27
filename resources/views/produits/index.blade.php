@extends('layouts.app')

@section('titre', 'Produits')
 
@section('contenu')


<div class="container-fluid">
    <div class="row">
        <div class="text-center mb-5">
            <h1>Gestion de produit</h1>
        </div>
    </div>

    <div class="row borT">
        @if (count($produitDists)) 
            @foreach($produitDists as $produitDist)
                <div class="col-xl-2 borB text-center">
                    <h3>{{$produitDist->nom}}</h3>
                        <a class="btn btn-danger mb-3" href="{{ route('produits.edit', [$produitDist->nom]) }}">Modifer</a>
                </div>
                <div class="col-xl-10 borB borL py-2">
                    <div class="container-fluid">
                        <div class="row">
                            @foreach($produits as $produit)  
                                @if ($produitDist->nom == $produit->nom)
                                    <div class="col-xl-1 my-1" style="background-color:{{ $produit->couleur->hex}};">
                                        <div class="box "></div>
                                    </div>
                                    <div class="col-xl-1">
                                        <p class="">{{$produit->couleur->nom}}</p>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    </div>
                </div>
            @endforeach
        @endif
    </div>
</div>

@endsection