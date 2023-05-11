@extends('layouts.appLogin')
 
@section('titre', 'Création de compte')
 
@section('contenu')
    <div class="container-fluid h-100" style="background-color:lightblue">
        <div class="row d-flex align-items-center h-100 ">
            <div class="col-lg-4 col-md-8 offset-lg-4 offset-md-2" style="background-color:lightblue">
                <form method="POST" action="{{ route('users.store') }}">​
                @csrf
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

@error('name')
<span class="text-danger">{{ $message }}</span>
@enderror

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>

<script src="{{asset('js/jsvalidation.js')}}"></script>

{!! JsValidator::formRequest('App\Http\Requests\UserRequest')!!}
@endsection
