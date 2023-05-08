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
        @if (count($campagnes->where('etat','!=',"Terminées"))== 0)
            <h1>Aucune campagne</h1>
        @endif

            @if (count($campagnes))
                @foreach($campagnes as $campagne)

                    @if ($campagne->etat != "Terminées")
                        <div class="col-xl-8">
                            <h1  class="ms-5">{{ $campagne->nom}}</h1>
                        </div>
                        @if ($campagne->etat == "Privé")
                        <div class="container-fluid col-xl-2 ">
                            <div class="row text-center text-end align-self-center pt-4 mt-2">
                            @if(is_null($campagnePublier))
                                <div class="col-xl-4">
                                    <form method="POST" action="{{route('campagnes.publication', [$campagne->id]) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-success">Publier</button>
                                    </form>
                                </div>
                                <div class="col-xl-4">
                                @else
                                <div class="offset-xl-4 col-xl-4">
                                @endif
                                    <a class="btn btn-info " href="{{ route('itemscommandes.rapportProduit', [$campagne->id]) }}"> Modifer</a>
                                </div>
                                <div class="col-xl-4">
                                    <form class="" method="POST" action="{{ route('campagnes.destroy', [$campagne->id]) }}">
                                        @csrf
                                        @method('DELETE')
                                            
                                        <button type="submit" class="btn btn-danger">Supprimer</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                            
                            <div class="col-xl-1 text-center pe-4">
                        @else

                            @if($campagne->etat == 'En cours')
                                    <div class="col-xl-1 align-self-center">
                                        <a class="btn btn-info" href="{{ route('campagnes.edit', [$campagne->id]) }}"> Modifer</a>
                                    </div>
                                    <div class="col-xl-1 text-center ps-5 pt-4 mt-2">
                                        <form method="POST" action="{{route('campagnes.termineeCampagne', [$campagne->id]) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-secondary">Terminée</button>
                                        </form>
                                    </div>
                                <div class="col-xl-2 text-end pe-5">
                            @else
                                <div class="col-xl-4 text-end pe-5">
                            @endif 
                        @endif
                            <h1 class="">{{ $campagne->etat}}</h1>
                        </div>
                    @endif

                @endforeach 
                @else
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