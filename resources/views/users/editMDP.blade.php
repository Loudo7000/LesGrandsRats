
@extends('layouts.appLogin')

@section('titre', 'Changer Mot de passe')
    
@section('contenu')    
    <div class="container-fluid h-100" style="background-color:lightblue">
        <div class="row h-100 ">
            <div class="col-lg-4 col-md-8 offset-lg-4 offset-md-2 align-self-center " style="background-color:lightblue">
                <div class="container-fluid" style="background-color:lightgray; box-shadow: 5px 5px;">

                    <form class="" method="POST" action="{{ route('users.mdpUpdate', [$user->id]) }}" enctype="multipart/form-data">
                        @csrf
                        @method('PATCH')
                        <div class="my-3 ">
                            <label class="form-label" style="color:orange; font-weight: bold;"><h3>Nouveau mot de passe</h3></label>
                            <input type="password" name="password" class="form-control">
                        </div>
                        <div class="my-3 ">
                            <label class="form-label" style="color:orange; font-weight: bold;"><h3>Confirmer le mot de passe</h3></label>
                            <input type="password" class="form-control" name="password_confirmation">
                        </div>
                        <hr>
                        <div class="mt-2">
                            <button type="submit" class="btn btn-dark mb-3">Confirmer</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

@error('name')
<span class="text-danger">{{ $message }}</span>
@enderror

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>

<script src="{{asset('js/jsvalidation.js')}}"></script>

{!! JsValidator::formRequest('App\Http\Requests\UserPasswordRequest')!!}
@endsection