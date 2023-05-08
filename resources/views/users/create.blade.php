@extends('layouts.appLogin')
 
@section('titre', 'Create Client')
 
@section('contenu')
    <div class="container-fluid h-100" style="background-color:lightblue">
        <div class="row d-flex align-items-center h-100 ">
            <div class="col-md-4 offset-4" style="background-color:lightblue">
                <form method="POST" action="{{ route('users.store') }}">​
                @csrf
                @if(isset($errors) && $errors->any())
                    <div class="alert alert-danger">
                        @foreach($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif
                    <div class="container-fluid" style="background-color:lightgray; box-shadow: 5px 5px;">
                        <div class="my-3 ">
                            <label for="emailInput" class="form-label" style="color:orange; font-weight: bold;">Nom complet</label>
                            <input class="form-control" type="text" name="nom" value="{{ old('nom') }}">
                        </div>
                        <div class="my-3 ">
                            <label for="emailInput" class="form-label" style="color:orange; font-weight: bold;">Adresse Email</label>
                            <input  class="form-control" type="email" placeholder="name@example.com"  name="email" value="{{ old('email') }}">
                        </div>
                        <hr>
                        <div class="mb-3">
                            <label for="pswInput" class="form-label" style="color:orange; font-weight: bold;">Mot de passe</label>
                            <input class="form-control" type="password" name="password" >
                        </div>
                        <div class="mb-3">
                            <label for="pswInput" class="form-label" style="color:orange; font-weight: bold;">Confirmer le mot de passe</label>
                            <input class="form-control" type="password" name="password_confirmation">
                        </div>
                        <hr>
                        <br>
                        <div class="mt-2">
                            <button type="submit" class="btn btn-dark btn-lg mb-3">Confirmer</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
