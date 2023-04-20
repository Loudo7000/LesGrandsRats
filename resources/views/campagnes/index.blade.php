@extends('layouts.app')
 
@section('titre', 'Campagnes')
 
@section('contenu')


<div class="container-fluid">

    <div class="row text-center">
    <h1  class="my-5">Liste des Campagnes</h1>
    </div>

    <div class="d-flex justify-content-end mx-5">
        <a href="{{ route('campagnes.create') }}" class="btn btn-primary">Ajouter une campagne</a>
    </div>

    <div class="container-fluid ">
        <div class="row list  my-5 py-4 ">
            @if (count($campagnes))
                @foreach($campagnes as $campagne)

                    @if ($campagne->etat != "Terminées")
                        <div class="col-xl-6 ">
                            <h1  class="ms-5">{{ $campagne->nom_campagne}}</h1>
                        </div>
                        <div class="col-xl-6 text-end">
                            <h1 class="me-5">{{ $campagne->etat}}</h1>
                        </div>
                    @endif

                @endforeach @else
                <p>Pas de campagnes en cours</p>
            @endif
        </div>

        <div class="row bor d-flex aligns-items-center">
            <div class="container-fuild">
                @if (count($campagnes))
                    @foreach($campagnes as $campagne)
                        @if ($campagne->etat == "Terminées")
                            <div class="row list py-4 m-3">
                                <div class="col-xl-6 ">
                                    <h4 class="ms-5">{{ $campagne->nom_campagne}}</h4>
                                </div>
                                <div class="col-xl-6 text-end">
                                    <h4 class="me-5">{{ $campagne->etat}}</h4>
                                </div>
                            </div>
                        @endif
                    @endforeach @else
                    <p>Pas de campagnes terminé</p>
                @endif
            </div>
        </div>

    </div>


    
</div>

        

@endsection