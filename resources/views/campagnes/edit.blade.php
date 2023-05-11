@extends('layouts.app')

@section('titre', 'Modification de campagne')
 
@section('contenu')
  
<div class="container-fluid">

    <div class="row text-center">
        <h1 class="my-5">{{ $campagne->nom }}</h1>
    </div>

    <div class="bor mx-5">

        <div class="container-fluid">

            <div class="row">
                @if (isset($campagne))

                    <div class="col-lg-6">
                        <div class="row">
                            <form method="POST" action="{{route('campagnes.update', [$campagne->id]) }}">
                                @csrf
                                @method('PATCH')
                                <div class=" my-5 col-lg-12">
                                    <label>Nom de la campagne</label>
                                    <input type="text" class="form-control" value="{{ old('nom', $campagne->nom) }}" name="nom">
                                </div>
                                <div class="my-5 col-lg-12">
                                    <label>Nombre d'items maximal</label>
                                    <input type="text" class="form-control" value="{{ old('nbmax', $campagne->nbmax) }}" name="nbmax">
                                </div>
                                <div class="mb-5 col-lg-2 ">
                                    <button type="submit" class="btn btn-primary">Modifier</button>
                                </div>
                            </form>

                        </div>
                    </div>

                    <div class="col-lg-6">

                        <div class="bor m-5">

                            <div class="col m-5">
                                @foreach($produitDists as $produitDist)
                                <div class="listItem p-4 row mt-3 align-self-center">
                                    <div class="col-lg-4">
                                        <h5><b>{{$produitDist->nom}}</b></h5>
                                    </div>
                                    <div class="col-lg-4 offset-lg-4">
                                        <a class="btn btn-primary" href="{{ route('produits.editCampagneProduit', [$produitDist->nom, $campagne->id]) }}">Éditer les couleurs</a>
                                    </div>
                                </div>
                                @endforeach
                                
                            </div>

                        
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

<div class="container-fluid pb-5">
        <div class="row">
            <div class="text-center mb-5 mt-4">
                <h1>Items disponibles</h1>
            </div>
        </div>

        <div class="row borT">
            @if(count($campagne->produits))
            @foreach($campagne->produits->unique('nom') as $campagneProduitDist)
                <div class="col-lg-2 borB text-center">
                    <h3>{{$campagneProduitDist->nom}}</h3>
                    <a href="{{ route('produits.detachCampagneProduit', [$campagneProduitDist->nom, $campagne->id]) }}" class="btn btn-danger mb-2">Supprimer</a>
                </div>
                <div class="col-lg-10 borB borL py-2">
                    <div class="container-fluid">
                        <div class="row">
                            @foreach($campagne->produits as $campagneProduit)  
                                @if ($campagneProduitDist->nom == $campagneProduit->nom)
                                    <div class="col-lg-1 col-md-1 my-1" style="background-color:{{ $campagneProduit->couleur->hex}};">
                                        <div class="box "></div>
                                    </div>
                                    <div class="col-lg-1 col-md-2">
                                        <p class="">{{$campagneProduit->couleur->nom}}</p>
                                    </div>
                                @endif
                            @endforeach
                            
                        </div>
                    </div>
                </div>
            @endforeach

            @else
            <h2 class="text-center mt-5">Aucun produits disponibles.</h2>
            @endif
        </div>
    </div>

@error('name')
<span class="text-danger">{{ $message }}</span>
@enderror

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>

<script src="{{asset('js/jsvalidation.js')}}"></script>

{!! JsValidator::formRequest('App\Http\Requests\CampagneRequest')!!}

@endsection