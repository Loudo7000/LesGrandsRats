@extends('layouts.app')

@section('titre', 'modification de produits')
 
@section('contenu')
  
<div class="container-fluid">
    <div class="row">
        <div class="text-center mb-5">
            <h1>Modification de {{$produitDist}}</h1>
        </div>
    </div>

    <div class="row borT">
            @foreach($couleurs as $couleur)
                    <div class="col-xl-2">
                        <div class="row  px-5">
                            <div class="col-xl-4 my-1 pb-5" style="background-color:{{ $couleur->hex}};">
                                <div class="box "></div>
                            </div>
                            <div class="col-xl-8">
                                <h3 class="">{{$couleur->nom}}</h3>
                            </div>
                            
                            @php 
                                $contain = false;
                            @endphp
                            
                            @foreach($produits as $produit)

                                @if( $produit->couleur->nom == $couleur->nom)
                                    @php 
                                        $contain = true;
                                    @endphp
                                @endif

                            @endforeach

                            @if($contain)
                            <div class="g-0">
                                <a class="btn btn-danger w-100"  href="">Supprimer</a>

                            </div>
                            @else
                            <div class="g-0">
                                <a class="btn btn-primary w-100" href="">Ajouter</a>

                            </div>
                            @endif
                        </div>
                    </div>
            @endforeach
    </div>
</div>

@endsection