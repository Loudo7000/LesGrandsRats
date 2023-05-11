@extends('layouts.app')
 
@section('titre', 'Modification Profil')
 
@section('contenu')

<div class="container-fluid">

    <h1>Modification du profil</h1>

    <div class="row">
        <form method="post" action="{{ route('users.update', [$user->id]) }}" enctype="multipart/form-data">

        @csrf

        @method('PATCH')
        <div class="form-group">
                <label>Nom d'utilisateur</label>
                <input type="text" class="form-control" name="nom" value="{{ old('nom', $user->nom) }}">
        </div>
        <div class="form-group">
                <label>Email</label>
                <input type="email" class="form-control" name="email" value="{{ old('email', $user->email) }}">
        </div>
            <button type="submit" class="btn btn-primary mt-3">Enregistrer</button>
        </form>
    </div>
</div>

@error('name')
<span class="text-danger">{{ $message }}</span>
@enderror

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>

<script src="{{asset('js/jsvalidation.js')}}"></script>

{!! JsValidator::formRequest('App\Http\Requests\UserEditRequest')!!}
@endsection