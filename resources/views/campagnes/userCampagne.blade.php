@extends('layouts.app')
 
@section('titre', 'UserCampagnes')
 
@section('contenu')

<div class="container-fluid">
    <div class="row">
        <h1 class="text-center">{{$campagneEnCours->nom}}</h1>
    </div>
</div>

<div class="row">
    @if (count($produitDists)) 
        @foreach($produitDists as $produitDist)
            <div class="col-xl-4">
                <form method="POST" action="{{ route('campagnes.commande') }}">​
                @csrf
                    <div class="card m-5">
                        <div class="card-header">
                            <h4>{{$produitDist->nom}}</h4>
                        </div>
                        <div class="card-body">
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <select class="form-select form-select-lg" aria-label="Default select example">
                                        <option value="0">Grandeur</option>
                                        <option value="XS">X-Small</option>
                                        <option value="S">Small</option>
                                        <option value="M">Medium</option>
                                        <option value="L">Large</option>
                                        <option value="XL">X-Large</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <select class="form-select form-select-lg" aria-label="Default select example">
                                        <option value="0">Nombre</option>
                                        @for ($i = 1; $i <= $campagneEnCours->nbmax; $i++)
                                            <option value="{{$i}}">{{$i}}</option>
                                        @endfor
                                    </select>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    @if (count($produits))
                                    <select class="form-select form-select-lg" aria-label="Default select example">
                                        <option value="0">Couleur</option>
                                        @foreach($produits as $produit)  
                                            @if ($produitDist->nom == $produit->nom) 
                                            <option value="{{$produit->couleur}}" style="color:{{$produit->couleur->hex}};">{{$produit->couleur->nom}}</option>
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
@endsection