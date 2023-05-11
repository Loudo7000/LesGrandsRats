@extends('layouts.app')

@section('titre', 'Profil')
 
@section('contenu')

    <div class="container-fluid">
        <div class="row m-5">
            <div class="col-md-6">
                @if(Session::get('user')->droit != 'su')
                    <div class="row align-items-center mb-5">
                        <div class="col-md-5 align-items-center">
                            <img classe="img-fluid" width="100%" src="{{asset('img/profile-logo-6.jpg')}}" alt="Image profil">
                            <i class="bi bi-pencil-square"></i>
                        </div>
                        <div class="col-md-4 align-items-center">
                            <h1 style="color:orange; font-size: 3vw;">{{$user->nom}}</h1>
                            <h3 style="font-size: 1.5vw;">{{$user->email}}</h3>
                        </div>
                        <div class="col-md-3"></div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <a href=" {{ route('users.edit', [Session::get('user')->id]) }} " class="btn btn-dark mb-3">Modifier le profil</a>
                        </div>
                        <div class="col-md-6"></div>
                    </div>
                @endif
            </div>
        </div>

        <div class="row" style="background-color: lightgray;">
            <h2 class="m-2" style="font-size: 2vw;">Mon panier</h3>
            <hr>
            @if (isset($itemscommandes)) 
                @foreach($itemscommandes as $itemscommande) 
                <div class="col-lg-6">

                    <div class="row panierList m-2 align-items-center" style="background-color:white;">

                        <div class="col-lg-10 col-md-8">
                                <h4 style="font-size: 1.3vw;">{{$itemscommande->produit}} / {{$itemscommande->couleur}} /
                                 {{$itemscommande->taille}} / x{{$itemscommande->quantite}}</h4>
                        </div>
                        <div class="col-lg-2 col-md-4">                        
                            <form class="mx-4" method="POST" action="{{ route('itemscommandes.destroy', [$itemscommande->id]) }}">
                                @csrf
                                @method('DELETE')
                                <div class="row">
                                    
                                    <button type="submit" class="btn btn-danger">Supprimer</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                @endforeach
            @else
            <p>Vous n'avez aucun items de commandé.</p>
            @endif
            <hr>
        </div>
    </div>

@endsection