@extends('layouts.app')

@section('titre', 'Rapport final')
 
@section('contenu')

<div class="container-fluid">
    <div class="row">
    @foreach($itemsCommandes->produit as $itemCommande)
        <div class="col-xl-6">
            <div class="row">
                <h1>{{$itemCommande->produit}}: 31</h1>
            </div>
            <div class="row">
                <div class="col-xl-10">
                    
                </div>
                <div class="col-xl-2">

                </div>
            </div>
        </div>
    @endforeach
    </div>
</div>

@endsection