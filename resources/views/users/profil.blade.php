<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="{{asset('css\login.css')}}">
</head>
<body>
    
    <div class="container-fluid m-5">
        <div class="row m-5">
            <div class="col-md-6">
                <div class="row align-items-center mb-5">
                    <div class="col-md-5 align-items-center">
                        <img classe="img-fluid" width="100%" src="{{asset('img/profile-logo-6.jpg')}}" alt="Image profil">
                        <i class="bi bi-pencil-square"></i>
                    </div>
                    <div class="col-md-4 align-items-center">
                        <h1 style="color:orange; font-size: 3vw;">Alexandre Carle</h1>
                        <h3 style="font-size: 2vw;">alex.carle@hotmail.com</h3>
                    </div>
                    <div class="col-md-3"></div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <button type="submit" class="btn btn-dark mb-3">Modifier le profil</button>
                    </div>
                    <div class="col-md-6"></div>
                </div>
            </div>
            <div class="col-md-6" style="background-color: lightgray;">
                
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</body>
</html>