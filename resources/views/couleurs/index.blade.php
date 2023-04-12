@extends('layouts.app')

@section('titre', 'Couleurs')
 
@section('contenu')

 <div class="container-fluid">
    <div class="row">
        @if (count($couleurs))
            @foreach($couleurs as $couleur)
                <div class="col-2">
                    <ul>
                    <h4>{{ $couleur->nom_couleur}}</h4>
                    <h4 style="background-color:rgb({{ $couleur->rgb}});"> rat</h4>
                    </ul>
                </div>
            @endforeach @else
            <p>Pas de couleur</p>
        @endif 
    </div>
 </div>
 
  

@endsection