@extends('layouts.app')

@section('titre', 'Produits')
 
@section('contenu')

<div class="text-center mb-5">
    <h1>Gestion de produit</h1>
</div>
    <div class="offset-6 col-3">
        <form method="post" action="{{ route('produits.store') }}" class="d-flex justify-content-between m-3">
        @csrf
        <div class="form-group m-2">
            <input type="text" class="form-control" placeholder="Nom du produit" name="nom_produit">
        </div>
        <div class="m-3 d-flex text-center">
            <label>Choix de taille</label>
            <input type="checkbox" name="taille_dispo" value="1">
        </div>
        <div class="m-2">
            <button type="submit" class="btn btn-primary">Ajouter</button>
        </div>
        </form>
    </div>


    <div class="offset-3 col-6"> 
        @if (count($produits)) 
            @foreach($produits as $produit)  
            
            <div class="form-control input-lg d-flex justify-content-between align-items-center mb-5">
            
                <div>
                    <label for="produits" class="mt-2">{{$produit->nom_produit}}</label>
                </div>

                @if($produit->taille_dispo == 1)
                <div>
                    <label>Comprend plusieurs tailles</label>
                </div>
                @endif
                
                <div>
                    <form method="POST" action="{{route('produits.destroy', [$produit->id]) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Supprimer</button>
                    </form>
                </div>
            </div>  
            @endforeach
        @else
        <p>Il n'y a aucun produit.</p>
        @endif
    

  

@endsection