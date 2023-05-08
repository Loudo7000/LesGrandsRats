@extends('layouts.app')

@section('titre', 'Rapport Acheteur')
 
@section('contenu')

<div class="container-fluid">
    <div class="row">
<h1 class="text-center my-5">Rapport d'usager</h1>


    @if (count($commandeUsers)) 
        @foreach($commandeUsers as $commandeUser)
            <div class="col-xl-4">
                
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title text-center">{{$commandeUser->user->nom}}</h4>
                            @foreach($itemscommandes as $itemscommande)  
                                @if ($commandeUser->user->nom == $itemscommande->user->nom)
                                    <div class="row">
                                        <div class="col-xl-8">
                                            <p class="card-text">{{$itemscommande->produit}} / {{$itemscommande->taille}} / x{{$itemscommande->quantite}} / </p>
                                            
                                        </div>
                                        <div class="col-xl-4">
                                            @if($itemscommande->paye == 'Non payé')
                                                <form class="mx-4" method="POST" action="{{route('itemscommandes.update', [$itemscommande->id]) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                        
                                                        <button type="submit" class="btn btn-danger mb-1">Payez</button>
                                                </form>
                                            @else
                                                <p class="pb-2">Payé</p>
                                            @endif
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        
                    </div>
                </div>

            </div>
        @endforeach
    @endif
           

<!-- 

                         -->
    </div>
</div>

@endsection