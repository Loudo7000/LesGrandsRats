
@extends('layouts.appLogin')

@section('titre', 'ChangementMDP')
    
@section('contenu')    
    <div class="container-fluid h-100" style="background-color:lightblue">
        <div class="row h-100 ">
            <div class="col-md-4 d-flex align-items-center offset-4" style="background-color:lightblue">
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
                            <input type="password" class="form-control">
                        </div>
                        <hr>
                        {{ $user->email }}
                        {{ $user->id }}
                        <div class="mt-2">
                            <button type="submit" class="btn btn-dark mb-3">Confirmer</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection