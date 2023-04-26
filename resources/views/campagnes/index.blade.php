@extends('layouts.app')
 
@section('titre', 'Campagnes')
 
@section('contenu')


<div class="container-fluid">

    <div class="row text-center">
    <h1  class="my-5">Liste des Campagnes</h1>
    </div>

    <div class="d-flex justify-content-end mx-5">
        <form method="post" action="{{ route('campagnes.store') }}">
        @csrf
            <button type="submit" class="btn btn-primary">Ajouter une campagne</button>
        </form>

    </div>

    <div class="container-fluid ">
        <div class="row list  my-5 py-4 ">
            @if (count($campagnes))
                @foreach($campagnes as $campagne)

                    @if ($campagne->etat != "Terminées")
                        <div class="col-xl-6 ">
                            <h1  class="ms-5">{{ $campagne->nom}}</h1>
                        </div>
                        @if ($campagne->etat == "Privé")
                            <div class="col-xl-4 text-end align-self-center">
                                <a class="btn btn-danger" href="{{ route('campagnes.edit', [$campagne->id]) }}"> Modifer</a>
                                <a class="btn btn-danger" href=""> Publier</a>
                            </div>
                            <div class="col-xl-2 text-end">
                        @else 
                            <div class="col-xl-2 offset-xl-4 text-center">
                        @endif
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
                                    <h4 class="ms-5">{{ $campagne->nom}}</h4>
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