@extends('layouts.app')

@section('titre', 'Produits')
 
@section('contenu')

<<<<<<< Updated upstream
    <div class="offset-3 col-6 align-self-center">
        <label for="exampleInputPassword1">Password</label>
        <div class="form-control d-flex justify-content-between align-items-center">
            <div>
            <p>test</p>
            </div>
        <div>
            <button type="submit" class="btn btn-primary">Submit</button>
            <button type="submit" class="btn btn-primary">Submit</button>
        </div>
    </div>
=======
<div class="text-center">
    <h1>Gestion de produit</h1>
</div>
    <div class="offset-3 col-6 mt-5"> 
        @if (count($produits)) 
            @foreach($produits as $produit)  
            
            <div class="form-control input-lg d-flex justify-content-between align-items-center mt-5">
            
                <div>
                    <label for="produits" class="mt-2">{{$produit->nom_produit}}</label>
                </div>
                
                <div>
                    <button type="submit" class="btn btn-info">Modifier</button>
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
    

            
>>>>>>> Stashed changes
  

@endsection