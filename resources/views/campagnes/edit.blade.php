@extends('layouts.app')

@section('titre', 'Ajout de campagne')
 
@section('contenu')
  
<div class="container-fluid">

    <div class="row text-center">
        <h1 class="my-5">Ajout de Campagne</h1>
    </div>

    <div class="bor mx-5">

        <div class="container-fluid">

            <div class="row">
                @if (isset($campagne))

                    <div class="col-xl-6">
                        
                        <form method="POST" action="{{route('campagnes.update', [$campagne->id]) }}">

                        <div class="my-5 col-xl-5">
                            <label>Nom de la campagne</label>
                            <input type="text" class="form-control" value="{{ old('nom', $campagne->nom) }}" name="nom">
                        </div>

                        <div class="col-xl-5 mb-5">
                            <label>Items disponibles</label>
                            <div class="listItem p-4">
                                test
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-6">

                        <div class="bor m-5">

                            <div class="col-xl-5 m-5">
                                @foreach($produitDists as $produitDist)
                                <div class="listItem p-4 d-flex row mt-3">
                                    <div class="col-xl-4">
                                        <label>{{$produitDist->nom}}</label>
                                    </div>
                                    <div class="offset-4 col-xl-4 input-group-large">
                                        <input type="number" class="form-control" min="0" max="5" value="{{ old('nbmax', $campagne->nbmax) }}">
                                    </div>
                                    <div class="col-xl-12">
                                        <a class="btn btn-primary" href="{{ route('produits.editCampagneProduit', [$produitDist->nom, $campagne->id]) }}">Éditer les couleurs</a>
                                    </div>
                                </div>
                                @endforeach
                                
                            </div>

                           
                        </div>
                    </div>
                        <div class="d-flex justify-content-start m-3">
                        <button type="submit" class="btn btn-primary">Modifier</button>
                        </div>
                    </form>
                </div>
            @endif
        </div>
    </div>

</div>

@endsection