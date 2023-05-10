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
                <div class="row">

                    @if ($campagne->etat != "Terminées")

                        <div class="col-xl-4">
                            <h2>{{ $campagne->nom}}</h2>
                        </div>

                        <!-- Privé -->
                        @if ($campagne->etat == "Privé")
                            @if(is_null($campagneEncours))
                                <div class="col-xl-1 offset-xl-4 align-self-center  text-center">
                                    <form method="POST" action="{{route('campagnes.publication', [$campagne->id]) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-success">Publier</button>
                                    </form>
                                </div>

                                <div class="col-xl-1 align-self-center  text-center">
                            @else
                                <div class="col-xl-1 offset-xl-5 align-self-center  text-center">
                            @endif

                                <form class="" method="POST" action="{{ route('campagnes.destroy', [$campagne->id]) }}">
                                    @csrf
                                    @method('DELETE')
                                        
                                    <button type="submit" class="btn btn-danger">Supprimer</button>
                                </form>
                            </div>

                            <div class="col-xl-2 align-self-center text-end">
                                <h1 class="">{{ $campagne->etat}}</h1>
                            </div>

                        @endif    
                        <!-- Privé -->  
                        
                        <!-- Sondage -->
                        @if ($campagne->etat == "Périodes de sondage")

                            <div class="col-xl-3 offset-xl-5 align-self-center text-end">
                                <h1 class="">{{ $campagne->etat}}</h1>
                            </div>
                        @endif        
                        <!-- Sondage -->

                        <!-- Paiement -->
                        @if ($campagne->etat == "Paiement")
                        
                            <div class="col-xl-2 offset-xl-3 align-self-center">
                                <a class="btn btn-secondary" href="{{ route('itemscommandes.rapportUser') }}">Rapport d'usager</a>
                                
                            </div>
                            <div class="col-xl-1 align-self-center text-center">
                                <form method="POST" action="{{route('campagnes.ramassage', [$campagne->id]) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-secondary">Ramassage</button>
                                </form>
                                
                            </div>

                            <div class="col-xl-2 align-self-center text-end">
                                <h1 class="">{{ $campagne->etat}}</h1>
                            </div>
                        @endif        
                        <!-- Paiement -->

                        <!-- Ramassage -->
                        @if ($campagne->etat == "Ramassage")
                        
                            <div class="col-xl-2 offset-xl-3 align-self-center">
                                <a class="btn btn-secondary" href="{{ route('itemscommandes.rapportUser') }}">Rapport d'usager</a>
                                
                            </div>
                            <div class="col-xl-1 align-self-center text-center">
                                <form method="POST" action="{{route('campagnes.termineeCampagne', [$campagne->id]) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-secondary">Terminées</button>
                                </form>
                                
                            </div>

                            <div class="col-xl-2 align-self-center text-end">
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



        <!-- Terminées -->
        <div class="row bor d-flex aligns-items-center">
            <div class="container-fuild">
                @if (count($campagnes))
                    @foreach($campagnes->sortKeysDesc() as $campagne)
                        @if ($campagne->etat == "Terminées")
                            <div class="row list py-4 m-3">
                                <div class="col-xl-6 ">
                                    <h4 class="ms-5">{{ $campagne->nom}}</h4>
                                </div>
                                
                                <div class="col-xl-2 align-self-center">
                                    <a class="btn btn-secondary" href="{{ route('itemscommandes.rapportUserFin',[$campagne->id]) }}">Rapport d'usager</a>
                                    
                                </div>
                                <div class="col-xl-2 align-self-center">
                                    <a class="btn btn-secondary" href="{{ route('itemscommandes.rapportProduit') }}">Rapport de produit</a>
                                    
                                </div>
                                <div class="col-xl-2 text-end">
                                    <h4 class="me-5">{{ $campagne->etat}}</h4>
                                </div>
                            </div>
                        @endif
                    @endforeach @else
                    <p>Pas de campagnes terminé</p>
                @endif
            </div>
        </div>
        <!-- Terminées -->

        
    </div>


    
</div>

        

@endsection