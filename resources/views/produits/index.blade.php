@extends('layouts.app')

@section('titre', 'Produits')
 
@section('contenu')


<div class="container-fluid">
    <div class="row">
        <div class="text-center mb-5">
            <h1>Gestion de produit</h1>
        </div>
    </div>

            <form class="form-group" method="POST" action="{{ route('produits.store') }}" enctype="multipart/form-data">
            @csrf
            @if(isset($errors) && $errors->any())
                    <div class="alert alert-danger">
                        @foreach($errors->all() as $error)
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif
                <div class="row">
                    <div class="col-md-6 col-lg-3 offset-lg-2">
                            <input class="my-3 form-control" placeholder="Nom du Produit" type="text" name="nom" value="{{ old('prenom') }}">
                    </div>
                    <div class=" col-md-4 col-lg-2 align-self-center">
                        <div class="form-check form-check-inline align-self-center">
                            <input class="form-check-input  align-self-center mt-2" type="checkbox" name="tailleDispo" id="inlineCheckbox1" value=1>
                            <label class="form-check-label" for="inlineCheckbox1">Taille Disponible ?</label>
                        </div>
                    </div>
                    <div class="col-md-2 col-lg-1">
                        <button type="submit" class="btn btn-danger mt-3 ">Ajouter</button>
                    </div>
                </div>
            </form>

    <div class="row borT">
        @if (count($produitDists)) 
            @foreach($produitDists as $produitDist)
                <div class="col-lg-2 borB text-center">
                    <h3>{{$produitDist->nom}}</h3>
                    <div class="row text-center">
                        <div class="col-lg-4 col-md-3 offset-xl-2 offset-md-3">
                            <a class="btn btn-danger mb-3" href="{{ route('produits.edit', [$produitDist->nom]) }}">Modifer</a>

                        </div>
                        <div class="col-lg-5 col-md-3">
                            <form class="mx-4" method="POST" action="{{ route('produits.destroyProduit', [$produitDist->nom]) }}">
                                @csrf
                                @method('DELETE')
                                <div class="row">
                                    
                                    <button type="submit" class="btn btn-danger">Supprimer</button>
                                </div>
                            </form>

                        </div>
                    </div>
                </div>
                <div class="col-lg-10 borB borL py-2">
                    <div class="container-fluid">
                        <div class="row">
                            @foreach($produits as $produit)  
                                @if ($produitDist->nom == $produit->nom)
                                    <div class="col-md-1 col-lg-1 my-1" style="background-color:{{ $produit->couleur->hex}};">
                                        <div class="box "></div>
                                    </div>
                                    <div class="col-md-2 col-lg-1">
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

@error('name')
<span class="text-danger">{{ $message }}</span>
@enderror

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>

<script src="{{asset('js/jsvalidation.js')}}"></script>

{!! JsValidator::formRequest('App\Http\Requests\ProduitRequest')!!}
@endsection