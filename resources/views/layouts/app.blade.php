<!DOCTYPE html>
<html lang="fr-ca">
<head>
  <meta charset="utf-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title> @yield('titre') </title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
  <script defer src="https://use.fontawesome.com/releases/v5.1.0/js/all.js" integrity="sha384-3LK/3kTpDE/Pkp8gTNp2gR/2gOiwQ6QaO7Td0zV76UFJVhqLl4Vl3KL1We6q6wR9" crossorigin="anonymous"></script>
  <link rel="stylesheet" href="{{asset('css\style.css')}}">
  <link rel="icon" type="image/png" href="{{asset('img/RatRouge.png')}}" />
  <script src="main.js"></script>
</head class="g-0">
<body class="g-0">

<!-- Side navigation -->
<div class="sidenav">
  <a href="http://127.0.0.1:8000/produits/index">Produits</a>
  <a href="http://127.0.0.1:8000/campagnes/index">Campagnes</a>
  <a href="http://127.0.0.1:8000/users/admin">Admin</a>

</div>

<!-- Page content -->
<div class="main ps-0 h-100">
@yield('contenu')
</div>
  
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/js/bootstrap.bundle.min.js" integrity="sha384-A3rJD856KowSb7dwlZdYEkO39Gagi7vIsF0jrRAoQmDKKtQBHUuLZ9AsSv4jD4Xa" crossorigin="anonymous"></script>

</body>
</html>