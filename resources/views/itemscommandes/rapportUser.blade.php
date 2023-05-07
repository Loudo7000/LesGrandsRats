@extends('layouts.app')

@section('titre', 'Rapport Acheteur')
 
@section('contenu')

<div class="container-fluid">
    @foreach($itemscommandes as $itemscommande)
    <div class="row ">
        <div class="col-xl-3">
            <h1>{{$itemscommande->user->nom}}</h1>
            
        </div>
        <div class="col-xl-3">
            <h1>{{$itemscommande->produit}}</h1>
            
        </div>
        <div class="col-xl-2">
            <h1>{{$itemscommande->couleur}}</h1>
            
        </div>
        <div class="col-xl-2">
            <h1>{{$itemscommande->taille}}</h1>
            
        </div>
        <div class="col-xl-1">
            <h3>{{$itemscommande->paye}}</h3>
            
        </div>
        <div class="col-xl-1  align-self-center">
            @if($itemscommande->paye == 'Non payé')
                <form class="mx-4 " method="POST" action="{{route('itemscommandes.update', [$itemscommande->id, 'Payé']) }}">
                    @csrf
                    @method('PATCH')
                        
                        <button type="submit" class="btn btn-danger ">Payez</button>
                </form>
            @else
                <form class="mx-4" method="POST" action="{{route('itemscommandes.update', [$itemscommande->id, 'Non Payé']) }}">
                    @csrf
                    @method('PATCH')
                        <button type="submit" class="btn btn-danger">Non Payé</button>
                </form>
            @endif
            
        </div>
    </div>
    @endforeach
</div>

@endsection