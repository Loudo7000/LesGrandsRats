@extends('layouts.app')
 
@section('titre', 'UserCampagnes commandes')
 
@section('contenu')

@if (\Session::has('message'))
    <div class="alert alert-success" role="alert">
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        <p>{!! \Session::get('message') !!}</p>
    </div>
@endif
@if(isset($errors) && $errors->any())
    <div class="alert alert-danger">
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        @foreach($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif

    <div class="container-fluid">
        <div class="row">
            <h1 class="text-center">{{$campagneEnCours->nom}}</h1>
        </div>
    </div>

    <div class="row">
        @foreach($campagneEnCours->produits->unique('nom') as $produitDist)
            <div class="col-lg-4">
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
                                        <option value=0>Grandeur</option>
                                        <option value="XS">X-Small</option>
                                        <option value="S">Small</option>
                                        <option value="M">Medium</option>
                                        <option value="L">Large</option>
                                        <option value="lg">X-Large</option>
                                    </select>

                                </div>
                                <div class="col-md-6">
                                    <input type="number"  name="quantite" value="0" min="1" max="{{$campagneEnCours->nbmax}}">
                                    <span>Nombre</span>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <select class="form-select form-select-lg" name="couleur" aria-label="Default select example">
                                        <option value=0>Couleur</option>
                                        @foreach($campagneEnCours->produits as $produit)  
                                            @if ($produitDist->nom == $produit->nom) 
                                                <option value="{{$produit->couleur->nom}}" style="color:{{$produit->couleur->hex}};">{{$produit->couleur->nom}}</option>
                                            @endif
                                        @endforeach
                                    </select>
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
    </div>

@error('name')
<span class="text-danger">{{ $message }}</span>
@enderror

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>

<script src="{{asset('js/jsvalidation.js')}}"></script>

{!! JsValidator::formRequest('App\Http\Requests\ItemsCommandeRequest')!!}
@endsection