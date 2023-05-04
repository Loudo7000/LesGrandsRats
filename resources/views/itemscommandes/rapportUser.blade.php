@extends('layouts.app')

@section('titre', 'Rapport Acheteur')
 
@section('contenu')

<div class="container-fluid">
    <div class="row ">
    @foreach($itemscommandes as $itemscommande)
    <div class="col-xl-3">
        <h1>{{$itemscommande->user->nom}}</h1>
        
    </div>
    <div class="col-xl-3">
        <h1>{{$itemscommande->produit}}</h1>
        
    </div>
    <div class="col-xl-3">
        <h1>{{$itemscommande->couleur}}</h1>
        
    </div>
    <div class="col-xl-1">
        <h1>{{$itemscommande->taille}}</h1>
        
    </div>
    @endforeach
    </div>
</div>

@endsection