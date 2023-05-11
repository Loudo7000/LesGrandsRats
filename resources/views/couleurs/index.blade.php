@extends('layouts.app')

@section('titre', 'Couleurs')
 
@section('contenu')

 <div class="container-fluid">
    
    <div class="row">
        <div class="text-center mb-5">
            <h1>Gestion de couleur</h1>
        </div>
    </div>

    <div class="row">
        
        <form class="" method="POST" action="{{ route('couleurs.store') }}" enctype="multipart/form-data">
            @csrf
            @if(isset($errors) && $errors->any())
                    <div class="alert alert-danger">
                        @foreach($errors->all() as $error)
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif
                <div class="row my-3 ">

                    <div class="col-lg-4 col-md-5 ps-3">
                            <input class=" form-control" placeholder="Nom de la couleur" type="text" name="nom" value="{{ old('nom_couleur') }}"> 
                    </div>
                    <div class="col-lg-1 col-md-2">
                        <input type="color" class="form-control form-control-color" name="hex" value="{{ old('hex') }}" >
                    </div>
                    <div class="col-lg-1 col-md-3">
                        <button type="submit" class="btn btn-primary">Ajouter</button>
                    </div>

                </div>
            </div>
        </form>
    </div>
    <div class="row mx-1">



    @foreach($couleurs as $couleur)
        <div class="col-lg-2 col-md-6 mt-4">
            
            <div class="card px-1">
                <div class="box" style="background-color:{{ $couleur->hex}};"></div>
                <div class="card-body">
                    <h3 class="text-center">{{$couleur->nom}}</h3>
                    
                </div>
                
                <form class="mx-4" method="POST" action="{{route('couleurs.destroy', [$couleur->id]) }}">
                    @csrf
                    @method('DELETE')
                    <div class="row">
                        
                        <button type="submit" class="btn btn-danger">Supprimer</button>
                    </div>
                </form>
            </div>
        </div>
    @endforeach
 </div>

@error('name')
<span class="text-danger">{{ $message }}</span>
@enderror

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>

<script src="{{asset('js/jsvalidation.js')}}"></script>

{!! JsValidator::formRequest('App\Http\Requests\CouleurRequest')!!}
@endsection