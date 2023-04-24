@extends('layouts.app')

@section('titre', 'Produits')
 
@section('contenu')

<div class="text-center mb-5">
    <h1>Gestion de produit</h1>
</div>
    <div class="offset-lg-4 col-lg-5 mb-4">

        <form method="post" action="{{ route('produits.store') }}" class="form-control input-lg d-flex justify-content-between align-items-center">
        @csrf
        <div class="form-group m-3">
            <input type="text" class="form-control" placeholder="Nom du produit" name="nom">
        </div>

        <div class="mt-2 d-flex">
            <label class="m-3">Choix de taille</label>
            <input class="mb-2" type="checkbox" name="taille_dispo" value="1">
        </div>

        <div class="m-3">
            <button type="submit" class="btn btn-primary">Ajouter</button>
        </div>
        </form>
    </div>
    

    <div class="offset-lg-3 col-lg-6 mt-3"> 
        @if (count($produits)) 
            @foreach($produits as $produit)  
            
            <div class="form-control input-lg d-flex justify-content-between align-items-center mb-5">
            
                <div>
                    <label for="produits" class="mt-2">{{$produit->nom}}/{{$produit->couleur->nom}}</label>
                </div>

                @if($produit->taille_dispo == 1)
                <div class="mt-2">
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
    </div>
    
    

  

@endsection