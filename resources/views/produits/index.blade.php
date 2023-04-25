@extends('layouts.app')

@section('titre', 'Produits')
 
@section('contenu')


<div class="container-fluid">
    <div class="row">
        <div class="text-center mb-5">
            <h1>Gestion de produit</h1>
        </div>
    </div>

    <div class="row">
    @if (count($produitDists)) 
        @foreach($produitDists as $produitDist)  
        
            <div class="col-xl-2">
            <p>{{$produitDist->nom}}</p>
                @foreach($produits as $produit)  

                    @if ($produitDist->nom == $produit->nom) 
                        <p class="" style="color:{{ $produit->couleur->hex}};">{{$produit->couleur->nom}}</p>


                    @endif
                @endforeach

            </div>
        @endforeach
    @endif
    </div>

    <div class="row">
        <div class="offset-xl-4 col-xl-4 mb-4">
            <form method="post" action="{{ route('produits.store') }}" class="form-control input-lg d-flex justify-content-between align-items-center">
                @csrf
                <div class="form-group m-3">
                    <input type="text" class="form-control" placeholder="Nom du produit" name="nom">
                </div>

                <div class="mt-2 d-flex">
                    <label class="m-3">Choix de taille</label>
                    <input class="mb-2" type="checkbox" name="tailleDispo" value="1">
                </div>

                <div class="m-3">
                    <button type="submit" class="btn btn-primary">Ajouter</button>
                </div>
            </form>
        </div>
    </div>

    <div class="row">
        <div class="offset-xl-2 col-xl-8 mt-5"> 
            @if (count($produits)) 
                @foreach($produits as $produit)  
                
                <div class="form-control input-lg d-flex justify-content-between align-items-center mb-5">
                
                    <div>
                        <label for="produits" class="mt-2">{{$produit->nom}}/{{$produit->couleur->nom}}</label>
                    </div>

                    @if($produit->tailleDispo == 1)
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
    </div>

</div>

@endsection