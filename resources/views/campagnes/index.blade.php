@extends('layouts.app')
 
@section('titre', 'Campagnes')
 
@section('contenu')


<div class="container-fluid">

    <div class="row text-center">
    <h1>Liste de Campagnes</h1>
    </div>

    <div class="container-fluid">
        <div class="row list my-5 py-4 ">
            @if (count($campagnes))
                @foreach($campagnes as $campagne)

                    @if ($campagne->etat != "Terminées")
                            <h1>{{ $campagne->nom_campagne}}</h1>
                    @endif

                @endforeach @else
                <p>Pas de campagne</p>
            @endif
        </div>

        <div class="row">
            
        @if (count($campagnes))
            @foreach($campagnes as $campagne)
                @if ($campagne->etat == "Terminées")
                    <h4>{{ $campagne->nom_campagne}}</h4>
                @endif
            @endforeach @else
            <p>Pas de campagne</p>
        @endif
        </div>
    </div>


    
</div>

        

@endsection