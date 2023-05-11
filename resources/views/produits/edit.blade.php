@extends('layouts.app')

@section('titre', 'modification de produits')
 
@section('contenu')
  
<div class="container-fluid">
    <div class="row">
        <div class="text-center mb-5">
            <h1>Modification de {{$produitDist->nom}}</h1>
        </div>
    </div>


    
    <form class="form-group" method="POST" action="{{ route('produits.update', [$produitDist->nom]) }}" enctype="multipart/form-data">
            @csrf
            @method('PATCH')
                <div class="row">
                    <div class="col-xl-1  align-self-center">
                        
                    <a class="btn btn-info" href="http://127.0.0.1:8000/produits/index">Retour</a>
                    </div>

                    <div class="col-xl-3 offset-xl-1">
                            <input class="my-3 form-control" placeholder="Nom du Produit" type="text" name="nom" value="{{ old('nom', $produitDist->nom) }}">
                    </div>
                    <div class="col-xl-1">
                        <div class="form-check form-check-inline">
                            @if($produitDist->tailleDispo)
                                <input class="form-check-input  align-self-center mt-4" type="checkbox" name="tailleDispo" id="inlineCheckbox1" value=0 >
                                <label class="form-check-label" for="inlineCheckbox1">Enlever les tailles ?</label>
                            @else
                                <input class="form-check-input  align-self-center mt-4" type="checkbox" name="tailleDispo" id="inlineCheckbox1" value=1 >
                                <label class="form-check-label" for="inlineCheckbox1">Ajouter les tailles ?</label>
                            @endif
                        </div>
                    </div>
                    <div class="col-xl-1">
                        <button type="submit" class="btn btn-danger mt-3 ">Modifier</button>
                    </div>
                </div>
            </form>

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
                        <form class="mx-4" method="POST" action="{{ route('produits.destroy', [$produitDist->nom, $couleur->id]) }}">
                            @csrf
                            @method('DELETE')
                            <div class="row">
                                
                                <button type="submit" class="btn btn-danger">Supprimer</button>
                            </div>
                        </form>
                    @else                            
                        <a class="btn btn-primary" href="{{ route('produits.storeCouleurProduit', [$produitDist->nom, $couleur->id]) }}">Ajouter</a>
                    @endif
                </div>
            </div>
        @endforeach
    </div>

@error('name')
<span class="text-danger">{{ $message }}</span>
@enderror

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>

<script src="{{asset('js/jsvalidation.js')}}"></script>

{!! JsValidator::formRequest('App\Http\Requests\ProduitRequest')!!}
@endsection