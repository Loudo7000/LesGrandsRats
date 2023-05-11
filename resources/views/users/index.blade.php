@extends('layouts.app')
 
@section('titre', 'Gestion Admin')
 
@section('contenu')
    
  <div class="location" id="home">
    <h1 id="home" class="my-5 pt-5 text-center">Compte des administrateurs</h1>
    <div class="d-flex justify-content-center">
      <a href="{{ route('users.create')}}" class="btn btn-primary text-center">Ajouter un Admin</a>
    </div>
    <div class="row mx-1 text-center">
      @if (count($users))
        @foreach($users as $user)

        <div class="col-lg-3 col-md-6 mt-4">
                
                <div class="card px-1 h-100">
                    <div class='mt-5'>
                      <img classe="img-fluid mt-5" width="60%" src="{{asset('img/profile-logo-6.jpg')}}" alt="Image profil">
                    </div>
                    <div class="card-body">
                        <h2 class="text-center">{{$user->nom}}</h2>
                        <h2 class="text-center">{{$user->email}}</h2>
                    </div>

                    <form class="mx-4" method="POST" action="{{route('users.destroy', [$user->id]) }}">
                        @csrf
                        @method('DELETE')
                        <div class="row">
                            
                            <button type="submit" class="btn btn-danger">Supprimer</button>
                        </div>
                    </form>

                </div>
            </div>
        @endforeach @else
        <p>Aucun Produit</p>
      @endif    
    </div>
  </div>

@endsection
    