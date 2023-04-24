@extends('layouts.app')

@section('titre', 'Ajout de campagne')
 
@section('contenu')
  
<div class="container-fluid">

    <div class="row text-center">
        <h1 class="my-5">Ajout de Campagne</h1>
    </div>

    <div class="bor mx-5">

        <div class="container-fluid">

            <div class="row">

                <div class="col-xl-6">

                    <div class="my-5 col-xl-5">
                        <label>Nom de la campagne</label>
                        <input type="text" class="form-control">
                    </div>

                    <div class="col-xl-5 mb-5">
                        <label>Items disponibles</label>
                        <div class="listItem p-4">
                            test
                        </div>
                    </div>
                    
                    <a href="{{ route('campagnes.store') }}" class="btn btn-primary mb-3"> Créer</a>
                </div>

                <div class="col-xl-6">

                    <div class="bor m-5">

                        <div class="col-xl-5 m-5">

                            <div class="listItem p-4 row">
                                <div class="col-xl-4">
                                    <label>Nom item</label>
                                </div>
                                <div class="offset-4 col-xl-4 input-group-large">
                                    <input type="number" class="form-control" min="0" max="5" value="0">
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-12 mt-5">
                            <div class="ligne p-4">
                                <a href="{{ route('campagnes.store') }}" class="btn btn-primary mb-3"> Ajouter</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

@endsection