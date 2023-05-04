@extends('layouts.app')
 
@section('titre', 'UserCampagnes commandes')
 
@section('contenu')

@if(isset($campagneEnCours))
    <div class="container-fluid">
        <div class="row">
            <h1 class="text-center">{{$campagneEnCours->nom}}</h1>
        </div>
    </div>



    <div class="row">
        @if (count($produitDists)) 
            @foreach($produitDists as $produitDist)
                <div class="col-xl-4">
                    <form method="POST" action="{{ route('itemscommandes.commande', [$produitDist->nom]) }}">​
                    @csrf
                        <div class="card m-5">
                            <div class="card-header">
                                <h4>{{$produitDist->nom}}</h4>
                            </div>
                            <div class="card-body">
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <select class="form-select form-select-lg" name="taille" aria-label="Default select example">
                                            <option value="0">Grandeur</option>
                                            <option value="XS">X-Small</option>
                                            <option value="S">Small</option>
                                            <option value="M">Medium</option>
                                            <option value="L">Large</option>
                                            <option value="XL">X-Large</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <input type="number"  name="quantite" value="0" min="1" max="{{$campagneEnCours->nbmax}}">
                                        <span>Nombre</span>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        @if (count($produits))
                                        <select class="form-select form-select-lg" name="couleur" aria-label="Default select example">
                                            <option value="0">Couleur</option>
                                            @foreach($produits as $produit)  
                                                @if ($produitDist->nom == $produit->nom) 
                                                <option value="{{$produit->couleur->nom}}" style="color:{{$produit->couleur->hex}};">{{$produit->couleur->nom}}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                        @endif
                                    </div>
                                    <div class="col-md-6">

                                    </div>
                                </div>
                                <button type="submit" class="btn btn-primary">Commander</button>
                            </div>
                        </div>
                    </form>
                </div>
            @endforeach
        @endif
    </div>
@else
<div class="text-center center" style="background-color: lightgray; font-size: 2vw;">
    Aucune Campagne en cours
</div>
@endif
@endsection