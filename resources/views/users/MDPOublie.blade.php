@extends('layouts.appLogin')
 
@section('titre', 'Create Client')
 
@section('contenu')
    <div class="container-fluid h-100" style="background-color:lightblue">
        <div class="row h-100 ">
            <div class="col-md-4 d-flex align-items-center offset-4" style="background-color:lightblue">
                <div class="container-fluid" style="background-color:lightgray; box-shadow: 5px 5px;">
                    <form class="" method="post" action="{{ route('users.mdpchange') }}" enctype="multipart/form-data">
                    @csrf
                        <div class="my-3 ">
                            <label for="emailInput" class="form-label" style="color:orange; font-weight: bold;"><h3>Veuillez entrer votre adresse email</h3></label>
                            <input type="email" class="form-control" name="email" placeholder="name@example.com">
                        </div>
                        @if(isset($errors) && $errors->any())
                            @foreach($errors->all() as $error)
                                <p>{{ $error }}</p>
                            @endforeach
                        @endif
                        <hr>
                        <div class="mt-2">
                            <button type="submit" class="btn btn-dark mb-3">Confirmer</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
