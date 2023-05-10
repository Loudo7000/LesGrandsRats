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
<<<<<<< Updated upstream
        <div class="row list  my-5 py-4 ">
            @if (count($campagnes))
                @foreach($campagnes as $campagne)

                    @if ($campagne->etat != "Terminées")
                        <div class="col-xl-8 ">
                            <h1  class="ms-5">{{ $campagne->nom}}</h1>
=======
        <div class="row list m-3 py-4 ">
        @if (count($campagnes->where('etat','!=',"Terminées"))== 0)
            <h1>Aucune campagne</h1>
        @endif


        @if (count($campagnes))
            @foreach($campagnes as $campagne)
                <div class="row">
                    @if ($campagne->etat != "Terminées")
                        <div class="col-xl-4 col-md-4">
                            <h2>{{ $campagne->nom}}</h2>
>>>>>>> Stashed changes
                        </div>
                        @if ($campagne->etat == "Privé")
<<<<<<< Updated upstream
                        <div class="container-fluid col-xl-2 ">
                            <div class="row text-center text-end align-self-center pt-4 mt-2">
                            @if(is_null($campagnePublier))
                                <div class="col-xl-4">
                                    <form method="POST" action="{{route('campagnes.updateEtat', [$campagne->id]) }}">
=======
                            @if(is_null($campagneEncours))
                                <div class="col-xl-1 col-md-1 offset-xl-1 offset-md-1 align-self-center text-center">
                                    <form method="POST" action="{{route('campagnes.publication', [$campagne->id]) }}">
>>>>>>> Stashed changes
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-success">Publier</button>
                                    </form>
                                </div>
<<<<<<< Updated upstream
                                <div class="col-xl-4">
                                @else
                                <div class="offset-xl-4 col-xl-4">
                                @endif
                                    <a class="btn btn-info" href="{{ route('campagnes.edit', [$campagne->id]) }}"> Modifer</a>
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
                            
                            <div class="col-xl-1 text-center pe-5">
                        @else 
                            <div class="col-xl-4 text-end pe-5">
                        @endif
                            <h1 class="">{{ $campagne->etat}}</h1>
                        </div>
                    @endif

                @endforeach @else
                <p>Pas de campagnes en cours</p>
            @endif
        </div>

        <div class="row bor d-flex aligns-items-center">
=======
                                <div class="col-xl-1 col-md-1 offset-xl-1 offset-md-1 align-self-center text-center">
                            @else
                                <div class="col-xl-1 col-md-1 offset-xl-1 offset-md-1 align-self-center  text-center">
                            @endif
                                    <form method="POST" action="{{ route('campagnes.destroy', [$campagne->id]) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger">Supprimer</button>
                                    </form>
                                </div>
                            <div class="col-xl-4 col-md-4 align-self-center text-end">
                                <h1>{{ $campagne->etat}}</h1>
                            </div>
                        @endif    
                        <!-- Privé -->  
                        
                        <!-- Sondage -->
                        @if ($campagne->etat == "Périodes de sondage")
                            <div class="col-xl-8 col-md-8 align-self-center text-end">
                                <h1>{{ $campagne->etat}}</h1>
                            </div>
                        @endif        
                        <!-- Sondage -->

                        <!-- Paiement -->
                        @if ($campagne->etat == "Paiement")
                            <div class="col-xl-2 col-md-2 offset-xl-1 offset-md-1 align-self-center text-center">
                                <a class="btn btn-secondary" href="{{ route('itemscommandes.rapportUser') }}">Rapport d'usager</a>
                            </div>
                            <div class="col-xl-2 col-md-2 align-self-center text-center">
                                <form method="POST" action="{{route('campagnes.ramassage', [$campagne->id]) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-secondary">Ramassage</button>
                                </form>
                            </div>
                            <div class="col-xl-3 col-md-3 align-self-center text-end">
                                <h1>{{ $campagne->etat}}</h1>
                            </div>
                        @endif        
                        <!-- Paiement -->

                        <!-- Ramassage -->
                        @if ($campagne->etat == "Ramassage")
                            <div class="col-xl-1 offset-xl-4 col-md-1 offset-md-4 align-self-center">
                                <a class="btn btn-secondary" href="{{ route('itemscommandes.rapportUser') }}">Rapport d'usager</a>
                            </div>
                            <div class="col-xl-1 col-md-1 align-self-center text-center">
                                <form method="POST" action="{{route('campagnes.termineeCampagne', [$campagne->id]) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-secondary">Terminées</button>
                                </form>
                            </div>
                            <div class="col-xl-2 col-md-2 align-self-center text-end">
                                <h1 class="">{{ $campagne->etat}}</h1>
                            </div>
                        @endif        
                        <!-- Ramassage -->
                    @endif
                </div>
            @endforeach
        @endif
        </div>
    </div>
        <div class="row bor d-flex aligns-items-center m-3">
>>>>>>> Stashed changes
            <div class="container-fuild">
                @if (count($campagnes))
                    @foreach($campagnes as $campagne)
                        @if ($campagne->etat == "Terminées")
                            <div class="row list m-3">
                                <div class="col-xl-5 col-md-5">
                                    <h4>{{ $campagne->nom}}</h4>
                                </div>
<<<<<<< Updated upstream
                                <div class="col-xl-6 text-end">
                                    <h4 class="me-5">{{ $campagne->etat}}</h4>
=======
                                <div class="col-xl-2 col-md-2 align-self-center">
                                    <a class="btn btn-sm btn-secondary" href="{{ route('itemscommandes.rapportUser') }}">Rapport d'usager</a>
                                </div>
                                <div class="col-xl-2 col-md-2 align-self-center">
                                    <a class="btn btn-sm btn-secondary" href="{{ route('itemscommandes.rapportUser') }}">Rapport d'usager</a>
                                </div>
                                <div class="col-xl-3 col-md-3 text-end">
                                    <h4 class="me-5" style="color:red;">{{ $campagne->etat}}</h4>
>>>>>>> Stashed changes
                                </div>
                            </div>
                        @endif
                    @endforeach @else
                    <p>Pas de campagnes terminé</p>
                @endif
            </div>
<<<<<<< Updated upstream
        </div>

=======
        </div>   
>>>>>>> Stashed changes
    </div>
</div>    

@endsection