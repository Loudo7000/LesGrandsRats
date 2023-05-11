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

                        <div class="col-md-4 col-lg-4">
                            <h2>{{ $campagne->nom}}</h2>
                        </div>

                        <!-- Privé -->
                        @if ($campagne->etat == "Privé")
                        <div class="col-md-6 col-lg-6 align-self-center">
                            <div class="row text-end">
                                @if(is_null($campagneEncours))
                                        <div class="col-md-4 col-lg-2 offset-lg-6 align-self-center  text-end">
                                            <form method="POST" action="{{route('campagnes.publication', [$campagne->id]) }}">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn btn-success">Publier</button>
                                            </form>
                                        </div>

                                        <div class="col-md-4 col-lg-2 align-self-center  text-end">
                                    @else
                                        <div class="col-md-4 col-lg-2  offset-md-1 offset-lg-8 align-self-center  text-end">
                                    @endif
                                        <a class="btn btn-primary" href="{{ route('campagnes.edit', [$campagne->id]) }}">Modifier</a>

                                    </div>

                                    <div class="col-md-4 col-lg-2 align-self-center  text-end">
                                        <form class="" method="POST" action="{{ route('campagnes.destroy', [$campagne->id]) }}">
                                            @csrf
                                            @method('DELETE')
                                                
                                            <button type="submit" class="btn btn-danger">Supprimer</button>
                                        </form>
                                    </div>
                            </div>
                        </div>


                            <div class="col-md-2 col-lg-2 align-self-center text-end">
                                <h2 class="">{{ $campagne->etat}}</h2>
                            </div>

                        @endif    
                        <!-- Privé -->  
                        
                        <!-- Sondage -->
                        @if ($campagne->etat == "Périodes de sondage")
                        <div class="col-md-4 col-lg-3  offset-lg-3 align-self-center text-end">
                                <h2 class=""> Fin : {{ $campagne->dateFinSondage}}</h2>
                            </div>

                            <div class="col-md-4 col-lg-2 align-self-center text-end">
                                <h2 class="">{{ $campagne->etat}}</h2>
                            </div>
                        @endif        
                        <!-- Sondage -->

                        <!-- Paiement -->
                        @if ($campagne->etat == "Paiement")
                        
                            <div class="col-md-6  col-lg-6 align-self-center">
                                <div class="row text-end">
                                    <div class="col-md-6 col-lg-2 offset-lg-8 align-self-center text-end">
                                        <a class="btn btn-secondary" href="{{ route('itemscommandes.rapportUser') }}">Rapport usager</a>
                                    </div>
                                    <div class="col-md-6 col-lg-2 align-self-center text-end">
                                        <form method="POST" action="{{route('campagnes.ramassage', [$campagne->id]) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-info">Ramassage</button>
                                        </form>
                                        
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-2 col-lg-2 align-self-center text-end">
                                <h2 class="">{{ $campagne->etat}}</h2>
                            </div>
                        @endif        
                        <!-- Paiement -->

                        <!-- Ramassage -->
                        @if ($campagne->etat == "Ramassage")
                            <div class="col-md-6 col-lg-6 align-self-center">
                                <div class="row text-end">
                                    <div class="col-md-6 col-lg-2 offset-xl-8 align-self-center">
                                        <a class="btn btn-secondary" href="{{ route('itemscommandes.rapportUser') }}">Rapport usager</a>
                                        
                                    </div>
                                    <div class="col-md-6 col-lg-2 align-self-center text-end">
                                        <form method="POST" action="{{route('campagnes.termineeCampagne', [$campagne->id]) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-info">Terminées</button>
                                        </form>
                                        
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-2 col-lg-2 align-self-center text-end">
                                <h2 class="">{{ $campagne->etat}}</h2>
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
            <div class="container-fluid g-0 p-0">
                @if (count($campagnes))
                    @foreach($campagnes->sortKeysDesc() as $campagne)
                        @if ($campagne->etat == "Terminées")
                            <div class="row list py-4 m-3">
                                <div class="col-md-4 col-lg-4">
                                    <h4 class="">{{ $campagne->nom}}</h4>
                                </div>
                                
                                <div class="col-md-6 col-lg-6 align-self-center p-0">
                                    <div class="row">
                                        <div class="col-md-6 col-lg-2 offset-lg-8 col-lg-2">
                                            <a class="btn btn-secondary" href="{{ route('itemscommandes.rapportUserFin',[$campagne->id]) }}">Rapport usager</a>
                                            
                                        </div>
                                        <div class="col-md-6 col-lg-2 col-lg-2">
                                            <a class="btn btn-secondary" href="{{ route('itemscommandes.rapportProduitFin',[$campagne->id]) }}">Rapport produit</a>
                                            
                                        </div>
                                    </div>

                                </div>
                                <div class="col-md-2 col-lg-2 align-self-center text-end">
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