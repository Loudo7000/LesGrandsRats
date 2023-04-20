@extends('layouts.app')

@section('titre', 'Couleurs')
 
@section('contenu')

 <div class="container-fluid">
    <div class="row">
        <form class="" method="POST" action="{{ route('couleurs.store') }}" enctype="multipart/form-data">
            @csrf
                <div class="row my-3 ">

                    <div class="col-xl-4 col-md-5 ps-3">
                            <input class=" form-control" placeholder="Nom de la couleur" type="text" name="nom_couleur" value="{{ old('nom_couleur') }}"> 
                    </div>
                    <div class="col-xl-1 col-md-2">
                        <input type="color" class="form-control form-control-color" name="hex" value="{{ old('hex') }}" >
                    </div>
                    <div class="col-xl-1 col-md-3">
                        <button type="submit" class="btn btn-primary">Ajouter</button>
                    </div>

                </div>
            </div>
        </form>
    </div>
    <div class="row mx-1">
        @if (count($couleurs))
            @foreach($couleurs as $couleur)
                <div class="col-2 pe-5 g-0">
                    <h4>{{ $couleur->nom_couleur}}</h4>
                    <h4 style="background-color:{{ $couleur->hex}};"> rat</h4>
                    <form class="m-0" method="POST" action="{{route('couleurs.destroy', [$couleur->id]) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Supprimer</button>
                    </form>
                </div>
            @endforeach @else
            <p>Pas de couleur</p>
        @endif 
    </div>
 </div>
 
  

@endsection