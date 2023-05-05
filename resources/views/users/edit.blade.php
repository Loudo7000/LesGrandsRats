@extends('layouts.app')
 
@section('titre', 'Modification Profil')
 
@section('contenu')

<div class="container-fluid">

    <h1>Modification du profil</h1>

    <div class="row">
        <form method="post" action="{{ route('users.update', [$user->id]) }}" enctype="multipart/form-data">

        @csrf
        @if(isset($errors) && $errors->any())
            <div class="alert alert-danger">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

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


@endsection