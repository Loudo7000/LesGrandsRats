@extends('layouts.appLogin')
 
@section('titre', 'Create Client')
 
@section('contenu')
    <div class="container-fluid h-100" style="background-color:lightblue">
        <div class="row h-100 ">
            <div class="col-md-4  d-flex align-items-center offset-4" style="background-color:lightblue">
                <div class="container-fluid" style="background-color:lightgray; box-shadow: 5px 5px;">
                    <div class="my-3 ">
                        <label for="emailInput" class="form-label" style="color:orange; font-weight: bold;">Nom complet</label>
                        <input class="form-control" type="text" name="nom" value="{{ old('nom_user') }}">
                    </div>
                    <div class="my-3 ">
                        <label for="emailInput" class="form-label" style="color:orange; font-weight: bold;">Adresse Email</label>
                        <input  class="form-control" type="email" placeholder="name@example.com"  name="email" value="{{ old('email') }}">
                    </div>
                    <br>
                    <div class="mb-3">
                        <label for="pswInput" class="form-label" style="color:orange; font-weight: bold;">Mot de passe</label>
                        <input class="form-control" type="password" name="password" >
                    </div>
                    <div class="mb-3">
                        <label for="pswInput" class="form-label" style="color:orange; font-weight: bold;">Confirmer le mot de passe</label>
                        <input class="form-control" type="password" name="password_confirmation">
                    </div>
                    <br>
                    <br>
                    <div class="mt-2">
                        <button type="submit" class="btn btn-dark btn-lg mb-3">Confirmer</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
