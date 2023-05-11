<!DOCTYPE html>
<html lang="fr-ca">
<head>
  <meta charset="utf-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title> @yield('titre') </title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
  <script defer src="https://use.fontawesome.com/releases/v5.1.0/js/all.js" integrity="sha384-3LK/3kTpDE/Pkp8gTNp2gR/2gOiwQ6QaO7Td0zV76UFJVhqLl4Vl3KL1We6q6wR9" crossorigin="anonymous"></script>
  <script src="//maxcdn.bootstrapcdn.com/bootstrap/3.3.0/js/bootstrap.min.js"></script>
  <script src="//code.jquery.com/jquery-1.11.1.min.js"></script>
  <script src="//maxcdn.bootstrapcdn.com/bootstrap/3.3.0/js/bootstrap.min.js"></script>
  <script src="//code.jquery.com/jquery-1.11.1.min.js"></script>
  <link href="//maxcdn.bootstrapcdn.com/bootstrap/3.3.0/css/bootstrap.min.css" rel="stylesheet" id="bootstrap-css">
  <link rel="stylesheet" href="{{asset('css\style.css')}}">
  <link rel="icon" type="image/png" href="{{asset('img/favicon.png')}}" />
  <script src="main.js"></script>
  <head><link href="//netdna.bootstrapcdn.com/font-awesome/3.2.1/css/font-awesome.css" rel="stylesheet"></head>
  <body>
    <div class="container-fluid h-100">
      <div class="row h-100">
        <div id="wrapper" class="g-0 h-100">
            <!-- Sidebar -->
            <div id="sidebar-wrapper">
                <img  class="img-fluid p-3" src="{{asset('img/favicon.png')}}" alt="">
                <ul class="sidebar-nav" style="margin-left:0;">
                    <li class="sidebar-brand">
                            <a href="#menu-toggle"  id="menu-toggle" style="margin-top:20px;float:right;" > <i class="fa fa-bars " style="font-size:20px !Important;" aria-hidden="true" aria-hidden="true"></i> 
                    </li>
                    <li>
                      <a class="dis" href="http://127.0.0.1:8000/profil"><span style="margin-left:10px;">Profil</span></a>
                    </li>
                    @if(Session::get('user')->droit == 'su')
                      <hr>
                      <li>
                          <a class="dis" href="{{ route('users.index') }}"><span style="margin-left:10px;">Admin</span></a>
                      </li>
                    @endif

                    @if(Session::get('publicCamp')== "Périodes de sondage")
                        <hr>
                        <li>
                            <a class="dis" href="{{ route('itemscommandes.userCampagne') }}"><span style="margin-left:10px;">En cours</span></a>
                        </li>
                    @endif
                    @if(Session::get('user')->droit!='client')
                      @if(Session::get('publicCamp')== "Paiement" || Session::get('publicCamp')== "Ramassage")

                        <hr>
                        <li>
                            <a class="dis" href="{{ route('itemscommandes.rapportUser') }}"><span style="margin-left:10px;">Rapport d'usager</span></a>
                        </li>
                        <li>
                            <a class="dis" href="{{ route('itemscommandes.rapportProduit') }}"><span style="margin-left:10px;">Rapport Produit</span></a>
                        </li>
                      @endif
                    <hr>
                    <li>
                        <a class="dis" href="{{ route('campagnes.index') }}"><span style="margin-left:10px;">Campagnes</span></a>
                    </li>
                    <li>
                        <a class="dis" href="http://127.0.0.1:8000/produits/index"><span style="margin-left:10px;">Produits</span></a>
                    </li>
                    <li>
                        <a class="dis" href="http://127.0.0.1:8000/couleurs/index"><span style="margin-left:10px;">Couleurs</span></a>
                    </li>
                    @endif
                    <hr>
                    <li>
                      <form  method="POST" action="{{ route('users.logout') }}" >
                        @csrf
                        <input class="pe-5" type="submit" value="Se Déconnecter">
                      </form>
                    </li>
                    <li>
                    {{Session::get('publicCamp')}}
                    </li>

                </ul>
            </div>
            <!-- /#sidebar-wrapper -->
            <!-- Page Content -->
            <div id="page-content-wrapper" class="g-0 h-100">
            @if(isset($errors) && $errors->any())
                <div class="alert alert-danger" role="alert">
                  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                  @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                  @endforeach
                </div>
              @endif

              @if (\Session::has('message'))
                <div class="alert alert-success" role="alert">
                  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                  <p>{!! \Session::get('message') !!}</p>
              </div>
            @endif
              @yield('contenu')
            </div>
            <!-- /#page-content-wrapper -->
        <!-- /#wrapper -->
      </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>
    <script src="{{asset('js/sideBarScript.js')}}"></script>
  </body>
</html>